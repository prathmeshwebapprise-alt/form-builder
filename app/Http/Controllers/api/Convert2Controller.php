<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Convert2Controller extends Controller
{
    public function convert(Request $request)
    {
        if (!$request->hasFile('prototype')) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        $pdf = $request->file('prototype');
        $pdfPath = $pdf->store('prototypes');
        $domain = $request['domain'];
        // dd($request->all(), $request->hasFile('prototype'), $request->file('prototype'), $domain);
        // dd($domain === 'sun',$domain=== 'alkem');

        // Convert PDF → Images
        $images = $this->convertPdfToImages(storage_path("app/private/$pdfPath"));

        // Extract structured data using OpenAI
        $fields = $this->extractFieldsFromImages($images);
        
        // Load sample HTML
        // $sample = file_get_contents(storage_path('app/public/sample.html'));
        $samplePath = $domain === 'sun' ? storage_path('app/public/sampleSun.html') : storage_path('app/public/sampleAlkem.html');
        $sample = file_get_contents($samplePath);
        
        // Merge sections from multiple pages
        $mergedData = ['sections' => []];
        foreach ($fields as $fieldJsonStr) {
            $parsed = json_decode($fieldJsonStr, true);
            if (isset($parsed['sections'])) {
                $mergedData['sections'] = array_merge($mergedData['sections'], $parsed['sections']);
            }
        }
        
        // Generate Blade
        $blade = $this->generateBlade($sample, $mergedData);

        $fileName = 'form_' . Str::random(5) . '.blade.php';
        Storage::put("generated/$fileName", $blade);

        return response()->json([
            'message' => 'Form generated',
            'file' => $fileName,
            'fields' => $mergedData
        ]);
    }

    private function convertPdfToImages($pdfPath)
    {
        $images = [];
        $imagick = new \Imagick();
        $imagick->readImage($pdfPath);

        foreach ($imagick as $index => $page) {
            $page->setImageFormat('jpg');
            $tempPath = storage_path('app/temp');

            if (!file_exists($tempPath)) {
                mkdir($tempPath, 0755, true);
            }

            $path = storage_path("app/temp/page_$index.jpg");
            $page->writeImage($path);

            $images[] = $path;
        }

        return $images;
    }

    private function extractFieldsFromImages($images)
    {
        $apiKey = env('OPENAI_API_KEY');

        $results = [];

        foreach ($images as $image) {
            $base64 = base64_encode(file_get_contents($image));

            $response = Http::withHeaders([
                'Authorization' => "Bearer $apiKey",
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => $this->getOcrPrompt()
                            ],
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => "data:image/jpeg;base64,$base64"
                                ]
                            ]
                        ]
                    ]
                ],
                'max_tokens' => 2000
            ]);

            $content = $response['choices'][0]['message']['content'] ?? '{}';
            
            // Remove markdown ```json ``` wrapper
            $content = preg_replace('/```json|```/', '', $content);

            // Trim extra spaces
            $results[] = trim($content);
        }
        
        return $results;
    }

    private function getOcrPrompt()
    {
        return <<<PROMPT
        Extract all form fields from this image.

        Return ONLY valid JSON in this format:

        {
        "sections": [
            {
            "title": "Section Name",
            "fields": [
                {
                "name": "snake_case_name",
                "label": "Field Label",
                "type": "text | radio | checkbox | textarea | select | table | range",
                "required": true/false,
                "options": ["if applicable"],
                "conditions": {
                    "field": "other_field",
                    "value": "value",
                    "action": "show"
                }
                }
            ]
            }
        ]
        }
        
        Rules:
        - COMPLETELY IGNORE the following:
            - Protocol Number
            - Protocol Version / Date
            - Study identifiers or codes
            - Logos (e.g., SUN Pharma)
            - Headers, footers, branding
        - Detect * as required
        - Detect "If yes specify" as condition
        - Infer field types correctly
        - Do NOT return text explanation
        PROMPT;
    }

    private function generateBlade($sampleHtml, $data)
    {
        // ✅ Step 1: Extract wrapper
        $parts = explode('<!-- FORM_FIELDS -->', $sampleHtml);
        $beforeFields = $parts[0] . "<!-- FORM_FIELDS -->\n                        <div class=\"questions_here row\">\n";
        
        $submitPosition = strpos($sampleHtml, '<div class="col-12 text-center">') !== false ? strpos($sampleHtml, '<div class="col-12 text-center">') : strpos($sampleHtml, '<div class="row mt-3 justify-content-end">');
        //<div class="row mt-3 justify-content-end">
        // If submit button exists, grab everything from there to `<script>` blocks
        if ($submitPosition !== false) {
            $afterFieldsRaw = substr($sampleHtml, $submitPosition);
            $scriptStart = strpos($afterFieldsRaw, '<script>');
            if ($scriptStart !== false) {
                $footerAndLayout = substr($afterFieldsRaw, 0, $scriptStart); 
            } else {
                $footerAndLayout = $afterFieldsRaw;
            }
        } else {
            // Fallback
            $footerAndLayout = "</div></form></div></div></div></div></section>@include('user.footer')";
        }

        // ✅ Step 2: Generate fields — each field gets a sequential q-index (q1, q2, ... qN)
        $fieldsHtml = '';
        $qIndex = 1; // global question counter across all sections
        $mergelabel = 'Patient No.';

        foreach ($data['sections'] ?? [] as $section) {

            $fieldsHtml .= "<div class='col-12'>
                                <div class='main_rs_title'>
                                    <h2><i class='fa-solid fa-arrows-to-dot me-2' style='color: #26529b;'></i>{$section['title']}</h2>
                                </div>
                            </div>";
            foreach ($section['fields'] as $field) {
                $mergelabel .=  '&&&'. $field['label'] ;
                $fieldsHtml .= $this->renderFieldAdvanced($field, $qIndex);
                $qIndex++;
            }            
            $fieldsHtml .= "<div class='from_group col-12'>
                                <div class='line'></div>
                            </div>";
        }

        // Close questions row
        $fieldsHtml .= "</div>\n";

        //  Step 3: Inject JS — pass total question count so scripts know the range
        $script = $this->generateScripts($data);

        //  Step 4: Final Blade
        $blade = $beforeFields . $fieldsHtml . "\n" . $footerAndLayout . "\n" . $script . "\n</body>\n</html>\n" . "<!-- MERGE_LABELS: \n{$mergelabel}\n -->";

        return $blade;
    }

    /**
     * Render a field using the sample.html naming convention:
     *   - text/textarea/select : name="q{N}_1_id"  id="q{N}_1_id"
     *   - radio/checkbox       : name="q{N}"  option ids: q{N}_{optIdx}_id  (1-based)
     *   - "other" container    : id="q{N}_other"
     *   - "other" textarea/input: name="q{N}_text"  id="q{N}_text"
     */
    private function renderFieldAdvanced($field, int $qIndex)
    {
        $label      = $field['label'] ?? 'Label';//also insert label into merge contemnt in blade as commented code and append for by &&& between next label
        $requiredStar = !empty($field['required']) ? '<span class="red_star">*</span>' : '';
        $type       = $field['type'] ?? 'text';

        // Canonical IDs — mirror sample.html exactly
        $qBase     = "q{$qIndex}";           // e.g. q5
        $qFieldId  = "{$qBase}_1_id";        // e.g. q5_1_id   (for text / select single input)
        $qOtherId  = "{$qBase}_other";       // e.g. q5_other  (container div id)
        $qTextName = "{$qBase}_text";        // e.g. q5_text   (other textarea/input name+id)

        $conditionAttr = '';
        if (!empty($field['conditions'])) {
            $cond = htmlspecialchars(json_encode($field['conditions']));
            $conditionAttr = "data-condition='$cond' style='display:none;'";
        }

        switch ($type) {

            // ── text / number / range ────────────────────────────────────────────
            case 'text':
            case 'range':
                return "<div class='from_group col-lg-4 col-md-4 col-sm-6 col-12 field-wrapper' id='wrap_{$qBase}' $conditionAttr>
                                <div class='mb-3'>
                                    <label for='{$qFieldId}' class='form-label'>$label $requiredStar</label>
                                    <input type='text' name='{$qFieldId}' id='{$qFieldId}' class='form-control' placeholder='Enter here'>
                                </div>
                            </div>";

            // ── textarea ─────────────────────────────────────────────────────────
            case 'textarea':
                return "<div class='from_group col-lg-6 col-md-6 col-sm-12 col-12 field-wrapper' id='wrap_{$qBase}' $conditionAttr>
                                <div class='mb-3'>
                                    <label for='{$qFieldId}' class='form-label'>$label $requiredStar</label>
                                    <textarea name='{$qFieldId}' id='{$qFieldId}' class='form-control' rows='3' placeholder='Enter here'></textarea>
                                </div>
                            </div>";

            // ── select (dropdown) ────────────────────────────────────────────────
            case 'select':
                $optionsHtml = '';
                $hasOther    = false;
                foreach ($field['options'] ?? [] as $opt) {
                    $value = $this->cleanOption($opt);

                    $optionsHtml .= "<option value='{$value}'>{$opt}</option>\n";
                    if (stripos($opt, 'other') !== false) {
                        $hasOther = true;
                    }
                }
                $html = "<div class='from_group col-lg-4 col-md-4 col-sm-6 col-12 field-wrapper' id='wrap_{$qBase}' $conditionAttr>
                                <div class='mb-3'>
                                    <label for='{$qFieldId}' class='form-label'>$label $requiredStar</label>
                                    <select name='{$qFieldId}' id='{$qFieldId}' class='form-control'>
                                        <option value=''>Select</option>
                                        {$optionsHtml}
                                    </select>
                                </div>
                            </div>";
                // "Other" — inline hidden textarea, same pattern as sample.html q5_other / q5_text
                if ($hasOther) {
                    $html .= "
                            <div class='mb-0 textarea-error' id='{$qOtherId}' style='display:none;'>
                                <label for='{$qOtherId}' class='mb-2'>Please Specify </label>
                                <textarea class='form-control' rows='3' id='{$qTextName}' name='{$qTextName}' placeholder='Enter here'></textarea>
                            </div>
                ";
                }
                return $html;

            // ── radio / checkbox ─────────────────────────────────────────────────
            case 'radio':
            case 'checkbox':
                $optionsHtml   = '';
                $hasOther      = false;
                $otherOptionIdx = null;
                foreach ($field['options'] ?? [] as $idx => $opt) {
                    $oneBasedIdx = $idx + 1;                           // q5_1_id, q5_2_id …
                    $optId       = "{$qBase}_{$oneBasedIdx}_id";
                    $value = $this->cleanOption($opt);

                    $optionsHtml .= "
                                        <input type='{$type}' name='{$qBase}' id='{$optId}' value='{$value}'>
                                        <label for='{$optId}' class='me-3'> {$opt}</label>
                    ";
                    if (stripos($opt, 'other') !== false) {
                        $hasOther      = true;
                        $otherOptionIdx = $oneBasedIdx;
                    }
                }

                // Outer wrapper — matches sample.html radio-error pattern
                $html = "<div class='from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error field-wrapper' id='wrap_{$qBase}' $conditionAttr>
                                <div class='mb-3'>
                                    <label for='' class='form-label'>$label $requiredStar</label>
                                    <p class='checkbox-group show-error mb-0'>
                                        {$optionsHtml}
                                    </p>";
                // "Other" — nested inside the same .mb-3, matches q5_other / q5_text pattern
                if ($hasOther) {
                    $html .= "<div class='mb-0 textarea-error' id='{$qOtherId}' style='display:none;'>
                                        <label for='{$qOtherId}' class='mb-2'>Please Specify </label>
                                        <textarea class='form-control' rows='3' id='{$qTextName}' name='{$qTextName}' placeholder='Enter here'></textarea>
                                    </div>";
                }
                $html .= "</div>
                            </div>";
                return $html;

            default:
                return '';
        }
    }

    private function cleanOption($opt)
    {
        $opt = trim($opt);

        // Remove A., B., C. prefixes
        $opt = preg_replace('/^[A-Z]\.\s*/', '', $opt);

        // Normalize case for checking
        $lower = strtolower($opt);

        // If contains "other"
        if (strpos($lower, 'other') !== false) {
            return 'Other';
        }

        // Remove "please specify" variations
        $opt = preg_replace('/[\s,()-]*please\s+specify/i', '', $opt);

        return trim($opt);
    }

    private function generateScripts($data)
    {
        // ── Build validation rules, "Other" merge JS, and restore JS from field metadata ──
        $rules             = [];
        $otherMergeLines   = [];
        $otherRestoreLines = [];
        $otherTextIds      = [];   // collect q{N}_text ids for disable/enable
        $qIndex            = 1;

        foreach ($data['sections'] ?? [] as $section) {
            foreach ($section['fields'] ?? [] as $field) {
                $type        = $field['type'] ?? 'text';
                $qBase       = "q{$qIndex}";
                $qFieldId    = "{$qBase}_1_id";
                $isRadioLike = in_array($type, ['radio', 'checkbox']);

                // validation rules
                if (!empty($field['required'])) {
                    if ($isRadioLike) {
                        $rules[] = "            {$qBase}: { required: true }";
                    } else {
                        $rules[] = "            {$qFieldId}: { required: true, noSpace: true }";
                    }
                }else if(in_array($type, ['text', 'textarea']) ) {
                     $rules[] = "            {$qFieldId}: { noSpace: true }";
                }

                // detect "Other" option
                $hasOther = false;
                foreach ($field['options'] ?? [] as $opt) {
                    if (stripos($opt, 'other') !== false) { $hasOther = true; break; }
                }

                if ($hasOther) {
                    $otherTextIds[] = "#{$qBase}_text";

                    // validation for text
                    if (!empty($field['required'])) {
                        $rules[] = "            {$qBase}_text: { required: true, noSpace: true }";
                    }

                    // submitHandler merge block
                    if ($isRadioLike) {
                        $otherMergeLines[] = <<<JS
                // {$qBase}: merge Other text for radio/checkbox
                (function(){
                    var checkedVal = \$('input[name="{$qBase}"]:checked').val() || '';
                    if (checkedVal.toLowerCase().indexOf('other') !== -1) {
                        formData.set('{$qBase}', checkedVal + ' - ' + \$('#{$qBase}_text').val());
                    }
                    formData.delete('{$qBase}_text');
                })();
JS;
                    } else {
                        $otherMergeLines[] = <<<JS
                // {$qFieldId}: merge Other text for select/text
                (function(){
                    var selVal = \$('#{$qFieldId}').val() || '';
                    if (selVal.toLowerCase().indexOf('other') !== -1) {
                        formData.set('{$qFieldId}', selVal + ' - ' + \$('#{$qBase}_text').val());
                    }
                    formData.delete('{$qBase}_text');
                })();
JS;
                    }

                    // data-load restore block
                    $fieldname = $isRadioLike ? $qBase : $qFieldId;
                    if ($isRadioLike) {
                        $otherRestoreLines[] = <<<JS
                    if (value.fieldname == '{$fieldname}') {
                        var parts = value.value.split(' - ');
                        if (parts[0] && parts[0].toLowerCase().indexOf('other') !== -1) {
                            \$('input[name="{$fieldname}"][value="' + parts[0] + '"]').prop('checked', true);
                            \$('#{$qBase}_other').show();
                            \$('#{$qBase}_text').val(parts.slice(1).join(' - '));
                            if (typeof \$('#{$qBase}_text').rules === 'function') {
                                \$('#{$qBase}_text').rules('add', 'required');
                                \$('#{$qBase}_text').rules('add', 'noSpace');
                            }
                        }
                    }
JS;
                    } else {
                        $otherRestoreLines[] = <<<JS
                    if (value.fieldname == '{$fieldname}') {
                        var parts = value.value.split(' - ');
                        if (parts[0] && parts[0].toLowerCase().indexOf('other') !== -1) {
                            \$('select[name="{$fieldname}"]').val(parts[0]).trigger('change');
                            \$('#{$qBase}_other').show();
                            \$('#{$qBase}_text').val(parts.slice(1).join(' - '));
                            if (typeof \$('#{$qBase}_text').rules === 'function') {
                                \$('#{$qBase}_text').rules('add', 'required');
                                \$('#{$qBase}_text').rules('add', 'noSpace');
                            }
                        }
                    }
JS;
                    }
                }

                $qIndex++;
            }
        }

        $rulesStr        = implode(",\n", $rules);
        $otherMergeStr   = implode("\n\n", $otherMergeLines);
        $otherRestoreStr = implode("\n", $otherRestoreLines);
        $otherTextIdsStr = implode(',', $otherTextIds);

        // ──────────────────────────────────────────────────────────────────────
        // Script 1: Load existing patient data + Edit button (mirrors sampleAlkem.html)
        // Script 2: Validation, Other toggle, data-condition, submitHandler
        // ──────────────────────────────────────────────────────────────────────
        return <<<SCRIPT
            <script>
                function escapeSelector(value) {
                    return value.replace(/([ #;&,.+*~':"!^\$[\\]()=>|\\/@])/g, '\\\\' + '\$1');
                }

                // ── Load existing patient data on page open ─────────────────────────────
                $.ajax({
                    url: "{{ route('get-patient-added-data') }}",
                    type: 'POST',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        patientNo: \$('#iPatientNo').val()
                    },
                    success: function (response) {
                        if (response !== '') {
                            \$("#formDataSubmit").attr('disabled', true);
                            if ('{$otherTextIdsStr}' !== '') { // prevent empty selector syntax error
                                \$('{$otherTextIdsStr}').attr('disabled', true);
                            }
                        }

                        \$.each(response, function (key, value) {
                            var elements = document.getElementsByName(value.fieldname);
                            elements.forEach(function (item) {
                                if (item.getAttribute("type") === 'radio') {
                                    var escapedValue = escapeSelector(value.value);
                                    \$("input[name='" + escapeSelector(value.fieldname) + "'][value='" + escapedValue + "']").prop('checked', true);
                                    \$('input[name="' + escapeSelector(value.fieldname) + '"]').attr("disabled", true);
                                } else if (item.tagName.toLowerCase() === "textarea") {
                                    \$("textarea[name='" + escapeSelector(value.fieldname) + "']").val(value.value).attr("disabled", true);
                                } else if (item.getAttribute("type") == 'checkbox') {
                                    var escapedFieldname = escapeSelector(value.fieldname);
                                    var escapedValue = escapeSelector(value.value);
                                    \$("input[name='" + escapedFieldname + "'][value='" + escapedValue + "']").prop('checked', true);
                                    \$('input[name="' + escapedFieldname + '"]').attr("disabled", true);
                                } else if (item.tagName.toLowerCase() === "select") {
                                    \$('#' + escapeSelector(value.fieldname)).val(value.value).trigger('change').attr("disabled", true);
                                } else {
                                    \$('#' + escapeSelector(value.fieldname)).val(value.value);
                                    \$('#' + escapeSelector(value.fieldname)).attr("readonly", true);
                                }
                            });

                            // Restore "Other" text fields from stored "OtherValue - text" pattern
            {$otherRestoreStr}
                        });

                        \$('input, textarea').each(function () {
                            if (\$(this).val() === '-') {
                                \$(this).val('');
                            }
                        });
                    }
                });

                // ── Edit button: re-enable all fields ──────────────────────────────────
                \$('.editpatientData').on('click', function () {
                    \$.ajax({
                        url: "{{ route('get-patient-added-data') }}",
                        type: 'POST',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            patientNo: \$('#iPatientNo').val()
                        },
                        success: function (response) {
                            \$("#formDataSubmit").attr('disabled', false);
                            if ('{$otherTextIdsStr}' !== '') {
                                \$('{$otherTextIdsStr}').attr('disabled', false);
                            }

                            \$.each(response, function (key, value) {
                                \$('input[name="' + value.fieldname + '"]').attr("disabled", false);
                                var elements = document.getElementsByName(value.fieldname);
                                elements.forEach(function (item) {
                                    if (item.getAttribute("type") === 'radio') {
                                        \$('input[name="' + value.fieldname + '"]').attr("disabled", false);
                                    } else if (item.tagName.toLowerCase() === "textarea") {
                                        \$("textarea[name='" + value.fieldname + "']").attr("disabled", false);
                                    } else if (item.tagName.toLowerCase() === "select") {
                                        \$("select[name='" + value.fieldname + "']").attr("disabled", false);
                                    } else {
                                        \$('#' + value.fieldname).attr("readonly", false);
                                    }
                                });
                            });

                            \$('input, textarea').each(function () {
                                if (\$(this).val() === '-') {
                                    \$(this).val('');
                                }
                            });
                        },
                        error: function (error) {
                            console.log('Error:', error);
                        }
                    });
                });
            </script>

            <script>
                jQuery.validator.addMethod("noSpace", function (value, element) {
                    return \$.trim(value).length > 0 || value.length === 0;
                }, "Please enter valid text, not just spaces.");

                // ── "Other" show / hide handler ─────────────────────────────────────────
                \$(function () {
                    function checkOther(fieldName) {
                        var el = \$('[name="' + fieldName + '"]');
                        if (!el.length) return;

                        var val = el.is(':radio, :checkbox')
                            ? (\$('[name="' + fieldName + '"]:checked').val() || '')
                            : (el.val() || '');

                        var qBase          = fieldName.replace(/_1_id\$/, '');
                        var otherContainer = \$('#' + qBase + '_other');
                        var otherInput     = \$('#' + qBase + '_text');

                        if (typeof val === 'string' && val.toLowerCase().indexOf('other') !== -1) {
                            otherContainer.show();
                            if (typeof otherInput.rules === 'function') {
                                otherInput.rules('add', { required: true, noSpace: true });
                            }
                        } else {
                            otherContainer.hide();
                            otherInput.val('');
                            if (typeof otherInput.rules === 'function') {
                                otherInput.rules('remove', 'required noSpace');
                                otherInput.valid();
                            }
                        }
                    }

                    \$('select, input[type="radio"], input[type="checkbox"]').on('change', function () {
                        checkOther(\$(this).attr('name'));
                    });

                    var _done = {};
                    \$('select, input[type="radio"], input[type="checkbox"]').each(function () {
                        var n = \$(this).attr('name');
                        if (n && !_done[n]) { checkOther(n); _done[n] = true; }
                    });

                    // ── data-condition show / hide ──────────────────────────────────────
                    \$('[data-condition]').each(function () {
                        var el        = \$(this);
                        var condition = el.data('condition');
                        if (typeof condition === 'string') condition = JSON.parse(condition);
                        var triggerName  = condition.field;
                        var triggerValue = condition.value;

                        function checkCondition() {
                            var triggerEl = \$('[name="' + triggerName + '"]');
                            var val = triggerEl.is(':radio, :checkbox')
                                ? (\$('[name="' + triggerName + '"]:checked').val() || '')
                                : (triggerEl.val() || '');

                            if (val == triggerValue) {
                                el.show();
                            } else {
                                el.hide();
                                el.find('input, select, textarea').val('');
                                el.find('input:radio, input:checkbox').prop('checked', false);
                            }
                        }

                        \$('[name="' + triggerName + '"]').on('change', checkCondition);
                        checkCondition();
                    });
                });

                // ── Validation & Submit ─────────────────────────────────────────────────
                \$('#validateForm').validate({
                    ignore: ".ignore",
                    rules: {
            {$rulesStr}
                    },
                    messages: {},
                    errorPlacement: function (error, element) {
                        var placement = \$(element).data('error');
                        if (element.is("textarea")) {
                            var parentDiv = element.closest('.textarea-error');
                            if (parentDiv.length) parentDiv.append(error);
                            else error.insertAfter(element);
                        } else if (element.is("select")) {
                            var parentDiv = element.closest('.field-wrapper').find('.mb-3');
                            if (parentDiv.length) parentDiv.append(error);
                            else error.insertAfter(element);
                        } else if (element.attr("type") === "checkbox") {
                            var parentDiv = element.closest('.checkbox-error');
                            var checkDiv = parentDiv.find('.show-error');
                            checkDiv.after(error);
                        } else if (element.attr("type") === "radio") {
                            var parentDiv = element.closest('.radio-error');
                            var radioDiv = parentDiv.find('.show-error');
                            radioDiv.after(error);
                        } else {
                            if (placement) {
                                \$(placement).append(error);
                            } else {
                                error.insertAfter(element);
                            }
                        }
                    },
                    submitHandler: function (form) {
                        \$("#formDataSubmit").attr('disabled', true);
                        var formData = new FormData(\$("#validateForm")[0]);

                        // ── Merge "Other" text values back into their parent field ─────
            {$otherMergeStr}

                        // ── Replace blank entries with "-" (matches sample.html pattern) ─
                        for (var pair of formData.entries()) {
                            if (pair[1] == '') {
                                formData.set(pair[0], '-');
                            }
                        }

                        \$.ajax({
                            url: "{{ url('patient-formData') }}",
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            headers: {
                                "X-CSRF-TOKEN": \$('meta[name="csrf-token"]').attr("content"),
                            },
                            dataType: "json",
                            success: function (response) {
                                if (response == 1) {
                                    \$.notify("Data added successfully !", "success");
                                    setTimeout(function () {
                                        window.location = "{{ url('/contract') }}";
                                    }, 700);
                                } else {
                                    \$.notify("Invalid Data Please Check!", "error");
                                    \$("#formDataSubmit").attr('disabled', false);
                                }
                            }
                        }); //ajax
                    }
                });
            </script>
        SCRIPT;
    }
}
