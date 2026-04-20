<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ConvertController extends Controller
{
    public function convert(Request $request)
    {
        // dd($request->all(), $request->hasFile('prototype'), $request->file('prototype'));
        // $sample = storage_path('app/public/sample.html');
        // Process the HTML file chat rest api to 

        if (!$request->hasFile('prototype')) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        $pdf = $request->file('prototype');
        $pdfPath = $pdf->store('prototypes');

        // Convert PDF → Images
        $images = $this->convertPdfToImages(storage_path("app/private/$pdfPath"));

        // Extract structured data using OpenAI
        $fields = $this->extractFieldsFromImages($images);
        
        // Load sample HTML
        $sample = file_get_contents(storage_path('app/public/sample.html'));
        
        // Generate Blade
        $blade = $this->generateBlade($sample, $fields);
        dd($fields,$blade);

        $fileName = 'form_' . Str::random(5) . '.blade.php';
        Storage::put("generated/$fileName", $blade);

        return response()->json([
            'message' => 'Form generated',
            'file' => $fileName,
            'fields' => $fields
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
            
            // $results[] = json_decode($content, true);
             // Remove markdown ```json ``` wrapper
            $content = preg_replace('/```json|```/', '', $content);

            // Trim extra spaces
            $results[] = trim($content);

        }
        
        // dd($results,$content);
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
    - Detect * as required
    - Detect "If yes specify" as condition
    - Infer field types correctly
    - Do NOT return text explanation
    PROMPT;
    }

    private function generateBlade($sampleHtml, $data)
    {
        $blade = $sampleHtml;

        $generatedFields = '';

        foreach ($data as $page) {
            if (!isset($page['sections'])) continue;

            foreach ($page['sections'] as $section) {
                $generatedFields .= "<h2>{$section['title']}</h2>";

                foreach ($section['fields'] as $field) {
                    $generatedFields .= $this->renderField($field);
                }
            }
        }
        // dd($generatedFields);

        // Replace placeholder in sample HTML
        return str_replace('<!-- FORM_FIELDS -->', $generatedFields, $blade);
    }

    private function renderField($field)
    {
        $name = $field['name'];
        $label = $field['label'];

        switch ($field['type']) {
            case 'text':
                return "
                    <div class='mb-3'>
                        <label>{$label}</label>
                        <input type='text' name='{$name}' class='form-control'>
                    </div>
                ";

            case 'radio':
                $options = '';
                foreach ($field['options'] ?? [] as $opt) {
                    $options .= "
                        <input type='radio' name='{$name}' value='{$opt}'> {$opt}
                    ";
                }

                return "<div><label>{$label}</label>{$options}</div>";

            default:
                return '';
        }
    }
}
