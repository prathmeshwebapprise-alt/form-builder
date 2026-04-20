<!DOCTYPE html>

<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
    <meta name="description" content="Alkem">
    <meta name="keywords" content="Alkem">
    <meta name="author" content="Alkem">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alkem</title>

    <!-- favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/admin/images/favicon.png') }}">

    <!-- designer css -->
    <link href="{{ asset('assets/front/css/ipup-style.css') }}" rel="stylesheet">

    <!-- all css end -->
</head>

<body>
    <section class="main_rs_section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="rs_white_shadow">
                        <input type="hidden" name="assesment_type" id="assesment_type" value="{{ $assessment_type }}">
                        {{ Form::open(['url' => '#', 'name' => 'validateForm', 'id' => 'validateForm', 'enctype' => 'multipart/form-data']) }}
                        @csrf
                        <input type="hidden" name="iPatientNo" id="iPatientNo" value="{{ $iPatientNo }}">
                        <div class="row">
                            <div class="col-6 my-auto">
                                <a href="{{ url('/contract') }}" class="back_arrow my-2"><i
                                        class="fa-solid fa-arrow-left mr-2"></i>
                                    Back</a>
                            </div>
                            <div class="col-6 text-end  my-auto">
                                <a href="#" class="back_edit editpatientData my-2"><i
                                        class="fa-solid fa-pen-to-square"></i></a>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="name_ip">
                                    <h3>Antibiotic Utilization</h3>
                                    <p class="m-0">Antibiotic Initiation, Optimization, and Supportive Care Practices
                                        in
                                        Acute Infections: A Real-World Multispecialty Study</p>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="main_rs_title">
                                    <h2><i class="fa-solid fa-arrows-to-dot me-2" style="color: #26529b;"></i>
                                        SECTION 1: SITE AND INVESTIGATOR DETAILS </h2>
                                </div>
                            </div>

                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="q1_id" class="form-label">Centre Name<span
                                            class="red_star">*</span></label>
                                    <input type="text" class="form-control" id="q1_1_id" name="q1_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="q2_id" class="form-label">Centre Address <span
                                            class="red_star">*</span></label>
                                    <input type="text" class="form-control" id="q2_1_id" name="q2_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>

                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="q3_1_id" class="form-label">Investigator Name<span
                                            class="red_star">*</span></label>
                                    <input type="text" class="form-control" id="q3_1_id" name="q3_1_id"
                                        placeholder="Enter here"
                                        value="{{ auth()->guard('doctor_activity')->user()->dr_name }}" readonly>
                                </div>
                            </div>

                            <!-- <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="q4_id" class="form-label">Patient&#39;s Age (years) <span class="red_star">*</span></label>
                                            <input type="text" class="form-control" id="q4_id" placeholder="Enter here">
                                        </div>
                                    </div> -->
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label">Specialty <span class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q5" id="q5_1_id" value="General Physician">
                                        <label for="q5_1_id" class="me-3">General Physician </label>

                                        <input type="radio" name="q5" id="q5_2_id" value="Consulting Physician">
                                        <label for="q5_2_id" class="me-3">Consulting Physician </label>

                                        <input type="radio" name="q5" id="q5_3_id" value="Surgeon">
                                        <label for="q5_3_id" class="me-3">Surgeon</label>

                                        <input type="radio" name="q5" id="q5_4_id" value="Pediatrician">
                                        <label for="q5_4_id" class="me-3">Pediatrician</label>

                                        <input type="radio" name="q5" id="q5_5_id" value="OBGY">
                                        <label for="q5_5_id" class="me-3">OBGY</label>

                                        <input type="radio" name="q5" id="q5_6_id" value="Other">
                                        <label for="q5_6_id" class="me-3">Other</label>
                                    </p>
                                    <div class="mb-0 textarea-error" id="q5_other" style="display:none;">
                                        <label for="q5_other" class="mb-2">Please Specify </label>
                                        <textarea class="form-control" rows="3" id="q5_text" name="q5_text"
                                            placeholder="Enter here"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label">Type of Facility <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q6" id="q6_1_id" value="Clinic">
                                        <label for="q6_1_id" class="me-3">Clinic</label>

                                        <input type="radio" name="q6" id="q6_2_id" value="Nursing Home">
                                        <label for="q6_2_id" class="me-3">Nursing Home</label>

                                        <input type="radio" name="q6" id="q6_3_id" value="Secondary">
                                        <label for="q6_3_id" class="me-3">Secondary</label>

                                        <input type="radio" name="q6" id="q6_4_id" value="Tertiary">
                                        <label for="q6_4_id" class="me-3">Tertiary</label>
                                    </p>
                                </div>
                            </div>

                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Patient Study ID </label>
                                    <input type="text" class="form-control" id="q7_1_id" name="q7_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Patient Initials <span
                                            class="red_star">*</span></label>
                                    <input type="text" class="form-control" id="q8_1_id" name="q8_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>

                            <div class="from_group col-12">
                                <div class="line"></div>
                            </div>

                            <div class="col-12">
                                <div class="main_rs_title">
                                    <h2><i class="fa-solid fa-arrows-to-dot me-2" style="color: #26529b;"></i>SECTION
                                        2:
                                        CLINICAL SETTING </h2>
                                </div>
                            </div>

                            <div class="from_group col-lg-12 col-md-12 col-sm-12 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label">Clinical Setting <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q9" id="q9_1_id" value="Outpatient (OPD)">
                                        <label for="q9_1_id" class="me-3">Outpatient (OPD) </label>

                                        <input type="radio" name="q9" id="q9_2_id" value="Inpatient (IPD)">
                                        <label for="q9_2_id" class="me-3">Inpatient (IPD) </label>
                                    </p>
                                    <div class="mb-0 textarea-error" id="q9_other" style="display:none;">
                                        <label for="q9_other" class="mb-2">If IPD Setting </label>
                                        <div class="row">
                                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                                <div class="mb-3">
                                                    <label for="" class="form-label"> Date of Admission <span
                                                            class="red_star">*</span></label>
                                                    <input type="date" class="form-control" id="q9_1_1_id"
                                                        name="q9_1_1_id" placeholder="Enter here">
                                                </div>
                                            </div>
                                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                                <div class="mb-3">
                                                    <label for="" class="form-label"> Date of Discharge <span
                                                            class="red_star">*</span></label>
                                                    <input type="date" class="form-control" id="q9_1_2_id"
                                                        name="q9_1_2_id" placeholder="Enter here">
                                                </div>
                                            </div>
                                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                                <div class="mb-3">
                                                    <label for="" class="form-label"> Length of Stay (days)
                                                        <span class="red_star">*</span></label>
                                                    <input type="text" class="form-control" id="q9_1_3_id"
                                                        name="q9_1_3_id" placeholder="Enter here"
                                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="main_rs_title">
                                    <h2><i class="fa-solid fa-arrows-to-dot me-2" style="color: #26529b;"></i>SECTION
                                        3:
                                        PATIENT DEMOGRAPHICS </h2>
                                </div>
                            </div>

                            <div class="from_group col-12">
                                <div class="line"></div>
                            </div>


                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Age (years) <span
                                            class="red_star">*</span></label>
                                    <input type="text" class="form-control" id="q10_1_id" name="q10_1_id"
                                        placeholder="Enter here"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Gender <span class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q11" id="q11_1_id" value="Male">
                                        <label for="q11_1_id" class="me-3">Male</label>

                                        <input type="radio" name="q11" id="q11_2_id" value="Female">
                                        <label for="q11_2_id" class="me-3">Female</label>
                                    </p>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 ">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Height (cm) </label>
                                    <input type="text" class="form-control" id="q12_1_id" name="q12_1_id"
                                        placeholder="Enter here"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Weight (kg) </label>
                                    <input type="text" class="form-control" id="q13_1_id" name="q13_1_id"
                                        placeholder="Enter here"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                </div>
                            </div>
                            <!-- <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                        <div class="mb-3">
                                            <label for="" class="form-label">Special Population <span class="red_star">*</span></label>
                                            <p>
                                                <input type="radio" name="q14" id="q14_1_id" value="Pediatric">
                                               <label for="q14_1_id" class="me-3">Pediatric </label>

                                                <input type="radio" name="q14" id="q14_2_id" value="Pregnant">
                                                <label for="q14_2_id" class="me-3">Pregnant </label>

                                                <input type="radio" name="q14" id="q14_3_id" value="Postpartum">
                                                <label for="q14_3_id" class="me-3">Postpartum</label>

                                                <input type="radio" name="q14" id="q14_4_id" value="Other">
                                                <label for="q14_4_id" class="me-3">Other</label>
                                            </p>
                                            <div class="mb-0 textarea-error" id="q14_other" style="display:none;">
                                                <label for="q14_other" class="mb-2">Please Specify </label>
                                                <textarea class="form-control" rows="3" id="q14_text" name="q14_text" placeholder="Enter here"></textarea>
                                            </div>
                                        </div>
                                    </div> -->
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Comorbidities <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q15" id="q15_1_id" value="Diabetes">
                                        <label for="q15_1_id" class="me-3">Diabetes </label>

                                        <input type="radio" name="q15" id="q15_2_id" value="HTN">
                                        <label for="q15_2_id" class="me-3">HTN </label>

                                        <input type="radio" name="q15" id="q15_3_id" value="Immunocompromised">
                                        <label for="q15_3_id" class="me-3">Immunocompromised</label>

                                        <input type="radio" name="q15" id="q15_4_id" value="Anemia">
                                        <label for="q15_4_id" class="me-3">Anemia</label>

                                        <input type="radio" name="q15" id="q15_5_id" value="Renal Diseases">
                                        <label for="q15_5_id" class="me-3">Renal Diseases</label>

                                        <input type="radio" name="q15" id="q15_6_id" value="Liver Diseases">
                                        <label for="q15_6_id" class="me-3">Liver Diseases</label>

                                        <input type="radio" name="q15" id="q15_7_id" value="Other">
                                        <label for="q15_7_id" class="me-3">Other</label>

                                        <input type="radio" name="q15" id="q15_8_id" value="None">
                                        <label for="q15_8_id" class="me-3">None</label>
                                    </p>
                                    <div class="mb-0 textarea-error" id="q15_other" style="display:none;">
                                        <label for="q15_other" class="mb-2">Please Specify </label>
                                        <textarea class="form-control" rows="3" id="q15_text" name="q15_text"
                                            placeholder="Enter here"></textarea>
                                    </div>
                                </div>
                            </div>



                            <div class="from_group col-12">
                                <div class="line"></div>
                            </div>

                            <div class="col-12">
                                <div class="main_rs_title">
                                    <h2><i class="fa-solid fa-arrows-to-dot me-2" style="color: #26529b;"></i>SECTION
                                        4:
                                        CLINICAL DETAILS</h2>
                                </div>
                            </div>

                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Date of Diagnosis </label>
                                    <input type="date" class="form-control" id="q16_1_id" name="q16_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Primary Diagnosis <span
                                            class="red_star">*</span></label>
                                    <input type="text" class="form-control" id="q17_1_id" name="q17_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Type of Acute Infection <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q17_1" id="q17_1_1_id"
                                            value="Respiratory tract infection">
                                        <label for="q17_1_1_id" class="me-3"> Respiratory tract infection</label>

                                        <input type="radio" name="q17_1" id="q17_1_2_id"
                                            value="Urinary tract infection">
                                        <label for="q17_1_2_id" class="me-3">Urinary tract infection</label>

                                        <input type="radio" name="q17_1" id="q17_1_3_id"
                                            value="Intra-abdominal infection">
                                        <label for="q17_1_3_id" class="me-3">Intra-abdominal infection</label>

                                        <input type="radio" name="q17_1" id="q17_1_4_id"
                                            value="Skin and soft tissue infection">
                                        <label for="q17_1_4_id" class="me-3"> Skin and soft tissue infection</label>

                                        <input type="radio" name="q17_1" id="q17_1_5_id"
                                            value="Post-operative infection">
                                        <label for="q17_1_5_id" class="me-3">Post-operative infection</label>

                                        <input type="radio" name="q17_1" id="q17_1_6_id"
                                            value="Gynecological infection">
                                        <label for="q17_1_6_id" class="me-3">Gynecological infection</label>

                                        <input type="radio" name="q17_1" id="q17_1_7_id" value="Pediatric infection">
                                        <label for="q17_1_7_id" class="me-3"> Pediatric infection</label>

                                        <input type="radio" name="q17_1" id="q17_1_8_id" value="Sepsis">
                                        <label for="q17_1_8_id" class="me-3">Sepsis</label>

                                        <input type="radio" name="q17_1" id="q17_1_9_id" value="Other">
                                        <label for="q17_1_9_id" class="me-3">Other</label>
                                    </p>
                                    <div class="mb-0 textarea-error" id="q17_1_other" style="display:none;">
                                        <label for="q17_1_other" class="mb-2">Please Specify </label>
                                        <textarea class="form-control" rows="3" id="q17_1_text" name="q17_1_text"
                                            placeholder="Enter here"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Severity <span class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q18" id="q18_1_id" value="Mild">
                                        <label for="q18_1_id" class="me-3"> Mild</label>

                                        <input type="radio" name="q18" id="q18_2_id" value="Moderate">
                                        <label for="q18_2_id" class="me-3">Moderate</label>

                                        <input type="radio" name="q18" id="q18_3_id" value="Severe">
                                        <label for="q18_3_id" class="me-3">Severe</label>
                                    </p>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Duration of Illness before antibiotic
                                        initiation
                                        (if available) (days)</label>
                                    <input type="text" class="form-control" id="q18_1_3_id" name="q18_1_3_id"
                                        placeholder="Enter here"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12  radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Microbial Culture Done <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q18_1" id="q18_1_1_id" value="Yes">
                                        <label for="q18_1_1_id" class="me-3"> Yes </label>

                                        <input type="radio" name="q18_1" id="q18_1_2_id" value="No">
                                        <label for="q18_1_2_id" class="me-3">No</label>
                                    </p>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">If yes, organism Identified</label>
                                    <input type="text" class="form-control" id="q18_2_1_id" name="q18_2_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Sensitivity Pattern (if
                                        available)</label>
                                    <input type="text" class="form-control" id="q18_3_1_id" name="q18_3_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>

                            <div class="from_group col-12">
                                <div class="line"></div>
                            </div>

                            <div class="col-12">
                                <div class="main_rs_title">
                                    <h2><i class="fa-solid fa-arrows-to-dot me-2" style="color: #26529b;"></i>SECTION
                                        5:
                                        PRIMARY ANTIBIOTIC DETAILS </h2>
                                </div>
                            </div>

                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Date of Antibiotic Initiation (DD/MM/YY)
                                        <span class="red_star">*</span></label>
                                    <input type="date" class="form-control" id="q19_1_id" name="q19_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Generic Name <span
                                            class="red_star">*</span></label>
                                    <input type="text" class="form-control" id="q20_1_id" name="q20_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Brand Name </label>
                                    <input type="text" class="form-control" id="q21_1_id" name="q21_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label">Indication <span class="red_star">*</span></label>
                                    <input type="text" class="form-control" id="q21_1_1_id" name="q21_1_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>

                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Antibiotic Class <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q22" id="q22_1_id" value="Cephalosporin">
                                        <label for="q22_1_id" class="me-3"> Cephalosporin</label>

                                        <input type="radio" name="q22" id="q22_2_id"
                                            value="Beta-lactam / beta-lactamase inhibitor">
                                        <label for="q22_2_id" class="me-3">Beta-lactam / beta-lactamase
                                            inhibitor</label>

                                        <input type="radio" name="q22" id="q22_3_id" value="Carbapenem">
                                        <label for="q22_3_id" class="me-3"> Carbapenem</label>

                                        <input type="radio" name="q22" id="q22_4_id" value="Aminoglycoside">
                                        <label for="q22_4_id" class="me-3">Aminoglycoside</label>

                                        <input type="radio" name="q22" id="q22_5_id" value="Fluroquinolone">
                                        <label for="q22_5_id" class="me-3">Fluroquinolone</label>

                                        <input type="radio" name="q22" id="q22_6_id" value="Other">
                                        <label for="q22_6_id" class="me-3">Other</label>
                                    </p>
                                    <div class="mb-0 textarea-error" id="q22_other" style="display:none;">
                                        <label for="" class="mb-2">Please Specify </label>
                                        <textarea class="form-control" rows="3" id="q22_text" name="q22_text"
                                            placeholder="Enter here"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Route <span class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q22_1" id="q22_1_1_id" value="Intravenous">
                                        <label for="q22_1_1_id" class="me-3"> Intravenous</label>

                                        <input type="radio" name="q22_1" id="q22_1_2_id" value="Intramuscular">
                                        <label for="q22_1_2_id" class="me-3">Intramuscular</label>
                                    </p>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Dose</label>
                                    <input type="text" class="form-control" id="q23_1_id" name="q23_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Frequency</label>
                                    <input type="text" class="form-control" id="q24_1_id" name="q24_1_id"
                                        placeholder="Enter here">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Duration of Therapy (days)</label>
                                    <input type="text" class="form-control" id="q25_1_id" name="q25_1_id"
                                        placeholder="Enter here"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Therapy Type <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q25_1" id="q25_1_1_id" value="Empirical">
                                        <label for="q25_1_1_id" class="me-3"> Empirical</label>

                                        <input type="radio" name="q25_1" id="q25_1_2_id" value="Targeted">
                                        <label for="q25_1_2_id" class="me-3">Targeted</label>
                                    </p>
                                </div>
                            </div>

                            <div class="from_group col-12">
                                <div class="line"></div>
                            </div>

                            <div class="col-12">
                                <div class="main_rs_title">
                                    <h2><i class="fa-solid fa-arrows-to-dot me-2" style="color: #26529b;"></i>SECTION
                                        6:
                                        ANTIBIOTIC OPTIMIZATION </h2>
                                </div>
                            </div>

                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Optimization Done <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q26" id="q26_1_id" value="Yes">
                                        <label for="q26_1_id" class="me-3"> Yes</label>

                                        <input type="radio" name="q26" id="q26_2_id" value="No">
                                        <label for="q26_2_id" class="me-3">No</label>

                                        <input type="radio" name="q26" id="q26_3_id" value="Not documented">
                                        <label for="q26_3_id" class="me-3">Not documented</label>
                                    </p>
                                    <div class="mb-0" id="q26_other" style="display:none;">
                                        <label for="" class="mb-2">If yes, select type of optimization
                                        </label>
                                        <p>
                                            <input type="radio" name="q26_1" id="q26_1_1_id"
                                                value="Continuation of same antibiotic">
                                            <label for="q26_1_1_id" class="me-3"> Continuation of same
                                                antibiotic</label>

                                            <input type="radio" name="q26_1" id="q26_1_2_id"
                                                value="Switch to another antibiotic">
                                            <label for="q26_1_2_id" class="me-3">Switch to another
                                                antibiotic</label>

                                            <input type="radio" name="q26_1" id="q26_1_3_id"
                                                value="Step-down to oral antibiotic">
                                            <label for="q26_1_3_id" class="me-3">Step-down to oral
                                                antibiotic</label>

                                            <input type="radio" name="q26_1" id="q26_1_4_id" value="De-escalation">
                                            <label for="q26_1_4_id" class="me-3">De-escalation</label>
                                        </p>
                                        <label id="q26_1-error" class="error" for="q26_1"></label>
                                    </div>
                                </div>
                            </div>

                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> A. Continuation of same antibiotic <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q27" id="q27_1_id" value="Yes">
                                        <label for="q27_1_id" class="me-3"> Yes</label>

                                        <input type="radio" name="q27" id="q27_2_id" value="No">
                                        <label for="q27_2_id" class="me-3">No</label>
                                    </p>
                                </div>
                                <div class="from_group">
                                    <div class="mb-3">
                                        <label for=" " class="form-label"> Duration continued (days) </label>
                                        <input type="text" class="form-control" id="q27_1_1_id" name="q27_1_1_id"
                                            placeholder="Enter here" readonly
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    </div>
                                </div>
                            </div>

                            <div class="from_group col-lg-12 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> B. Switch to another antibiotic <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q28" id="q28_1_id" value="Yes">
                                        <label for="q28_1_id" class="me-3"> Yes</label>

                                        <input type="radio" name="q28" id="q28_2_id" value="No">
                                        <label for="q28_2_id" class="me-3">No</label>
                                    </p>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> New Antibiotic Name (Generic name)
                                    </label>
                                    <input type="text" class="form-control" id="q28_1_1_id" name="q28_1_1_id"
                                        placeholder="Enter here" readonly>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Class </label>
                                    <input type="text" class="form-control" id="q28_1_2_id" name="q28_1_2_id"
                                        placeholder="Enter here" readonly>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Dose </label>
                                    <input type="text" class="form-control" id="q28_1_3_id" name="q28_1_3_id"
                                        placeholder="Enter here" readonly>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Frequency </label>
                                    <input type="text" class="form-control" id="q28_1_4_id" name="q28_1_4_id"
                                        placeholder="Enter here" readonly>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Duration (days) </label>
                                    <input type="text" class="form-control" id="q28_1_5_id" name="q28_1_5_id"
                                        placeholder="Enter here" readonly
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Reason for switch (if available)
                                    </label>
                                    <p>
                                        <input type="hidden" name="q28_4_h" value="-">
                                        <input type="radio" name="q28_4" id="q28_4_1_id" value="Lack of response"
                                            readonly>
                                        <label for="q28_4_1_id" class="me-3"> Lack of response</label>

                                        <input type="radio" name="q28_4" id="q28_4_2_id" value="Culture report"
                                            readonly>
                                        <label for="q28_4_2_id" class="me-3">Culture report</label>

                                        <input type="radio" name="q28_4" id="q28_4_3_id" value="Clinical improvement"
                                            readonly>
                                        <label for="q28_4_3_id" class="me-3"> Clinical improvement</label>

                                        <input type="radio" name="q28_4" id="q28_4_4_id" value="Other">
                                        <label for="q28_4_4_id" class="me-3">Other</label>
                                    </p>
                                    <div class="mb-0 textarea-error" id="q28_4_other" style="display:none;">
                                        <label for="" class="mb-2">Please Specify </label>
                                        <textarea class="form-control" rows="3" id="q28_4_text" name="q28_4_text"
                                            placeholder="Enter here"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="from_group col-lg-12 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> C. Step-down Oral Antibiotic <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q29" id="q29_1_id" value="Yes">
                                        <label for="q29_1_id" class="me-3"> Yes</label>

                                        <input type="radio" name="q29" id="q29_2_id" value="No">
                                        <label for="q29_2_id" class="me-3">No</label>
                                    </p>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Oral Antibiotic Name (Generic name)
                                    </label>
                                    <input type="text" class="form-control" id="q29_1_1_id" name="q29_1_1_id"
                                        placeholder="Enter here" readonly>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Class </label>
                                    <input type="text" class="form-control" id="q29_1_2_id" name="q29_1_2_id"
                                        placeholder="Enter here" readonly>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Dose </label>
                                    <input type="text" class="form-control" id="q29_1_3_id" name="q29_1_3_id"
                                        placeholder="Enter here" readonly>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Frequency </label>
                                    <input type="text" class="form-control" id="q29_1_4_id" name="q29_1_4_id"
                                        placeholder="Enter here" readonly>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12">
                                <div class="mb-3">
                                    <label for=" " class="form-label"> Duration (days) </label>
                                    <input type="text" class="form-control" id="q29_1_5_id" name="q29_1_5_id"
                                        placeholder="Enter here" readonly
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                </div>
                            </div>


                            <div class="from_group col-12">
                                <div class="line"></div>
                            </div>

                            <div class="col-12">
                                <div class="main_rs_title">
                                    <h2><i class="fa-solid fa-arrows-to-dot me-2" style="color: #26529b;"></i> SECTION
                                        7: SUPPORTIVE CARE </h2>
                                </div>
                            </div>



                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Antipyretics <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q30" id="q30_1_id" value="Yes">
                                        <label for="q30_1_id" class="me-3"> Yes</label>

                                        <input type="radio" name="q30" id="q30_2_id" value="No">
                                        <label for="q30_2_id" class="me-3">No</label>
                                    </p>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Analgesics <span class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q31" id="q31_1_id" value="Yes">
                                        <label for="q31_1_id" class="me-3"> Yes</label>

                                        <input type="radio" name="q31" id="q31_2_id" value="No">
                                        <label for="q31_2_id" class="me-3">No</label>
                                    </p>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> IV Fluids <span class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q32" id="q32_1_id" value="Yes">
                                        <label for="q32_1_id" class="me-3"> Yes</label>

                                        <input type="radio" name="q32" id="q32_2_id" value="No">
                                        <label for="q32_2_id" class="me-3">No</label>
                                    </p>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Nutritional Support <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q33" id="q33_1_id" value="Yes">
                                        <label for="q33_1_id" class="me-3"> Yes</label>

                                        <input type="radio" name="q33" id="q33_2_id" value="No">
                                        <label for="q33_2_id" class="me-3">No</label>
                                    </p>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Iron Therapy <span
                                            class="red_star">*</span></label>
                                    <p class="show-error mb-0">
                                        <input type="radio" name="q34" id="q34_1_id" value="Yes">
                                        <label for="q34_1_id" class="me-3"> Yes</label>

                                        <input type="radio" name="q34" id="q34_2_id" value="No">
                                        <label for="q34_2_id" class="me-3">No</label>
                                    </p>
                                    <div class="mb-0 textarea-error" id="q34_other" style="display:none;">
                                        <label for="" class="mb-2">If yes, Indication for iron therapy
                                        </label>
                                        <p>
                                            <input type="radio" name="q34_1" id="q34_1_1_id"
                                                value="Iron deficiency anemia">
                                            <label for="q34_1_1_id" class="me-3"> Iron deficiency anemia</label>

                                            <input type="radio" name="q34_1" id="q34_1_2_id"
                                                value="Anemia of infection">
                                            <label for="q34_1_2_id" class="me-3">Anemia of infection</label>

                                            <input type="radio" name="q34_1" id="q34_1_3_id"
                                                value="Post-operative anemia">
                                            <label for="q34_1_3_id" class="me-3"> Post-operative anemia</label>

                                            <input type="radio" name="q34_1" id="q34_1_4_id"
                                                value="Post-operative anemia">
                                            <label for="q34_1_4_id" class="me-3">Post-operative anemia</label>

                                            <input type="radio" name="q34_1" id="q34_1_5_id" value="Other">
                                            <label for="q34_1_5_id" class="me-3"> Other</label>
                                        </p>
                                        <label id="q34_1-error" class="error" for="q34_1"></label>
                                        <div class="mb-0 textarea-error" id="q34_1_other" style="display:none;">
                                            <label for="" class="mb-2">Please Specify </label>
                                            <textarea class="form-control" rows="3" id="q34_1_text" name="q34_1_text"
                                                placeholder="Enter here"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label"> Iron Type </label>
                                    <p class="show-error mb-0">
                                        <input type="hidden" name="q35_h" value="-">
                                        <input type="radio" name="q35" id="q35_1_id" value="Oral Iron">
                                        <label for="q35_1_id" class="me-3"> Oral Iron</label>

                                        <input type="radio" name="q35" id="q35_2_id" value="IV Iron">
                                        <label for="q35_2_id" class="me-3">IV Iron</label>
                                    </p>
                                    <div class="mb-0 textarea-error" id="q35_other" style="display:none;">
                                        <label for="" class="mb-2"> Oral Iron, specify </label>
                                        <textarea class="form-control" rows="3" id="q35_text" name="q35_text"
                                            placeholder="Enter here"></textarea>
                                    </div>
                                    <div class="mb-0 textarea-error" id="q35_1_other" style="display:none;">
                                        <label for="" class="mb-2"> IV Iron, specify </label>
                                        <textarea class="form-control" rows="3" id="q35_1_text" name="q35_1_text"
                                            placeholder="Enter here"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="from_group col-12">
                                <div class="line"></div>
                            </div>

                            <div class="col-12">
                                <div class="main_rs_title">
                                    <h2><i class="fa-solid fa-arrows-to-dot me-2" style="color: #26529b;"></i>
                                        SECTION
                                        8: CONCOMITANT DISEASES AND MEDICATIONS </h2>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Sr. No </th>
                                            <th>Concomitant Disease </th>
                                            <th>Duration of Disease </th>
                                            <th>Medication (generic name) </th>
                                            <th>Dose </th>
                                            <th>Frequency </th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                1
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="hidden" name="q36_1_1_h" value="-">
                                                    <input type="text" class="form-control" id="q36_1_1_id"
                                                        name="q36_1_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_1_2_id"
                                                        name="q36_1_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_1_3_id"
                                                        name="q36_1_3_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_1_4_id"
                                                        name="q36_1_4_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_1_5_id"
                                                        name="q36_1_5_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                <input type="hidden" name="q36_2_1_h" value="-">
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_2_1_id"
                                                        name="q36_2_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_2_2_id"
                                                        name="q36_2_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_2_3_id"
                                                        name="q36_2_3_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_2_4_id"
                                                        name="q36_2_4_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_2_5_id"
                                                        name="q36_2_5_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                3
                                            </td>
                                            <td>
                                                <input type="hidden" name="q36_3_1_h" value="-">
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_3_1_id"
                                                        name="q36_3_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_3_2_id"
                                                        name="q36_3_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_3_3_id"
                                                        name="q36_3_3_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_3_4_id"
                                                        name="q36_3_4_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_3_5_id"
                                                        name="q36_3_5_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                4
                                            </td>
                                            <td>
                                                <input type="hidden" name="q36_4_1_h" value="-">
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_4_1_id"
                                                        name="q36_4_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_4_2_id"
                                                        name="q36_4_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_4_3_id"
                                                        name="q36_4_3_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_4_4_id"
                                                        name="q36_4_4_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_4_5_id"
                                                        name="q36_4_5_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                5
                                            </td>
                                            <td>
                                                <input type="hidden" name="q36_5_1_h" value="-">
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_5_1_id"
                                                        name="q36_5_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_5_2_id"
                                                        name="q36_5_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_5_3_id"
                                                        name="q36_5_3_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_5_4_id"
                                                        name="q36_5_4_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q36_5_5_id"
                                                        name="q36_5_5_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="from_group col-12">
                                <div class="line"></div>
                            </div>

                            <div class="col-12">
                                <div class="main_rs_title">
                                    <h2><i class="fa-solid fa-arrows-to-dot me-2" style="color: #26529b;"></i>
                                        SECTION
                                        8: LABORATORY PARAMETERS (If available) </h2>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Parameter</th>
                                            <th>Date of Assessment </th>
                                            <th>Results (specify units)</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                Hemoglobin
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="date" class="form-control" id="q37_1_1_id"
                                                        name="q37_1_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q37_1_2_id"
                                                        name="q37_1_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                WBC
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="date" class="form-control" id="q37_2_1_id"
                                                        name="q37_2_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q37_2_2_id"
                                                        name="q37_2_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Platelets
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="date" class="form-control" id="q37_3_1_id"
                                                        name="q37_3_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q37_3_2_id"
                                                        name="q37_3_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                ESR
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="date" class="form-control" id="q37_4_1_id"
                                                        name="q37_4_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q37_4_2_id"
                                                        name="q37_4_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                CRP
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="date" class="form-control" id="q37_5_1_id"
                                                        name="q37_5_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q37_5_2_id"
                                                        name="q37_5_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                LFT - SGOT
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="date" class="form-control" id="q37_6_1_id"
                                                        name="q37_6_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q37_6_2_id"
                                                        name="q37_6_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                LFT - SGOT
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="date" class="form-control" id="q37_6_1_1_id"
                                                        name="q37_6_1_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q37_6_1_2_id"
                                                        name="q37_6_1_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Serum Creatinine
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="date" class="form-control" id="q37_7_1_id"
                                                        name="q37_7_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q37_7_2_id"
                                                        name="q37_7_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                eGFR
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="date" class="form-control" id="q37_8_1_id"
                                                        name="q37_8_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q37_8_2_id"
                                                        name="q37_8_2_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>

                                                <div class="mb-0">
                                                    <label class="form-label">Other, please specify</label>
                                                    <input type="text" class="form-control" id="q37_9_1_id"
                                                        name="q37_9_1_id" placeholder="Enter here">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="date" class="form-control" id="q37_9_2_id"
                                                        name="q37_9_2_id" placeholder="Enter here" readonly>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-0">
                                                    <input type="text" class="form-control" id="q37_9_3_id"
                                                        name="q37_9_3_id" placeholder="Enter here" readonly>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>


                            <div class="from_group col-12">
                                <div class="line"></div>
                            </div>

                            <div class="col-12">
                                <div class="main_rs_title">
                                    <h2><i class="fa-solid fa-arrows-to-dot me-2" style="color: #26529b;"></i>SECTION 9:
                                        ADVERSE EVENTS </h2>
                                </div>
                            </div>
                            <div class="from_group col-lg-4 col-md-4 col-sm-6 col-12 radio-error">
                                <div class="mb-3">
                                    <label for="" class="form-label">Any AE documented <span
                                            class="red_star">*</span></label>
                                    <p class="show-error">
                                        <input type="radio" name="q38" id="q38_1_id" value="Yes">
                                        <label for="q38_1_id" class="me-3">Yes</label>

                                        <input type="radio" name="q38" id="q38_2_id" value="No">
                                        <label for="q38_2_id" class="me-3">No</label>
                                    </p>
                                </div>
                            </div>
                            <div style="display:none;" id="q38_other">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Sr. No. </th>
                                                <th>AE term </th>
                                                <th>Date of onset </th>
                                                <th>Date of Resolution </th>
                                                <th>Severity </th>
                                                <th>Action Taken </th>
                                                <th>Outcome </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    1
                                                </td>
                                                <td>
                                                    <input type="hidden" name="q38_1_1_h" value="-">
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_1_1_id"
                                                            name="q38_1_1_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_1_2_id"
                                                            name="q38_1_2_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_1_3_id"
                                                            name="q38_1_3_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_1_4_id"
                                                            name="q38_1_4_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_1_5_id"
                                                            name="q38_1_5_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_1_6_id"
                                                            name="q38_1_6_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    2
                                                </td>
                                                <td>
                                                    <input type="hidden" name="q38_2_1_h" value="-">
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_2_1_id"
                                                            name="q38_2_1_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_2_2_id"
                                                            name="q38_2_2_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_2_3_id"
                                                            name="q38_2_3_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_2_4_id"
                                                            name="q38_2_4_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_2_5_id"
                                                            name="q38_2_5_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_2_6_id"
                                                            name="q38_2_6_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    3
                                                </td>
                                                <td>
                                                    <input type="hidden" name="q38_3_1_h" value="-">
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_3_1_id"
                                                            name="q38_3_1_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_3_2_id"
                                                            name="q38_3_2_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_3_3_id"
                                                            name="q38_3_3_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_3_4_id"
                                                            name="q38_3_4_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_3_5_id"
                                                            name="q38_3_5_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_3_6_id"
                                                            name="q38_3_6_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    4
                                                </td>
                                                <td>
                                                    <input type="hidden" name="q38_4_1_h" value="-">
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_4_1_id"
                                                            name="q38_4_1_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_4_2_id"
                                                            name="q38_4_2_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_4_3_id"
                                                            name="q38_4_3_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_4_4_id"
                                                            name="q38_4_4_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_4_5_id"
                                                            name="q38_4_5_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_4_6_id"
                                                            name="q38_4_6_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    5
                                                </td>
                                                <td>
                                                    <input type="hidden" name="q38_5_1_h" value="-">
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_5_1_id"
                                                            name="q38_5_1_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_5_2_id"
                                                            name="q38_5_2_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_5_3_id"
                                                            name="q38_5_3_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_5_4_id"
                                                            name="q38_5_4_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_5_5_id"
                                                            name="q38_5_5_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_5_6_id"
                                                            name="q38_5_6_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    6
                                                </td>
                                                <td>
                                                    <input type="hidden" name="q38_6_1_h" value="-">
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_6_1_id"
                                                            name="q38_6_1_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_6_2_id"
                                                            name="q38_6_2_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="date" class="form-control" id="q38_6_3_id"
                                                            name="q38_6_3_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_6_4_id"
                                                            name="q38_6_4_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_6_5_id"
                                                            name="q38_6_5_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="mb-0">
                                                        <input type="text" class="form-control" id="q38_6_6_id"
                                                            name="q38_6_6_id" placeholder="Enter here">
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" id="formDataSubmit" class="btn btn-primary mt-4">Submit</button>
                            </div>
                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('user.footer')

    <script>
        $(document).on("click", "input[type='date']", function () {
            if (!this.disabled && !this.readOnly && this.showPicker) {
                this.showPicker();
            }
        });
    </script>
    <script>
        $(function () {
            $("input[name='q5']").click(function () {
                if ($('#q5_6_id').is(":checked")) {
                    $("#q5_other").show();
                    $("#q5_text").rules('add', 'required');
                    $("#q5_text").rules('add', 'noSpace');
                } else {
                    $("#q5_other").hide();
                    $("#q5_text").rules('remove', 'required');
                    $("#q5_text").rules('remove', 'noSpace');
                    $("#q5_text").val('');
                }
            });
        });
        $(function () {
            $("input[name='q9']").click(function () {
                if ($('#q9_2_id').is(":checked")) {
                    $("#q9_other").show();
                    $("#q9_1_1_id").rules('add', 'required');
                    $("#q9_1_2_id").rules('add', 'required');
                    $("#q9_1_3_id").rules('add', 'required');
                    $("#q9_1_3_id").rules('add', 'noSpace');
                } else {
                    $("#q9_other").hide();
                    $("#q9_1_1_id").rules('remove', 'required');
                    $("#q9_1_2_id").rules('remove', 'required');
                    $("#q9_1_3_id").rules('remove', 'required');
                    $("#q9_1_3_id").rules('remove', 'noSpace');
                    $("#q9_1_1_id,#q9_1_2_id,#q9_1_3_id").val('');
                }
            });
        });

        $(function () {
            $("input[name='q15']").click(function () {
                if ($('#q15_7_id').is(":checked")) {
                    $("#q15_other").show();
                    $("#q15_text").rules('add', 'required');
                    $("#q15_text").rules('add', 'noSpace');
                } else {
                    $("#q15_other").hide();
                    $("#q15_text").rules('remove', 'required');
                    $("#q15_text").rules('remove', 'noSpace');
                    $("#q15_text").val('');
                }
            });
        });

        $(function () {
            $("input[name='q17_1']").click(function () {
                if ($('#q17_1_9_id').is(":checked")) {
                    $("#q17_1_other").show();
                    $("#q17_1_text").rules('add', 'required');
                    $("#q17_1_text").rules('add', 'noSpace');
                } else {
                    $("#q17_1_other").hide();
                    $("#q17_1_text").rules('remove', 'required');
                    $("#q17_1_text").rules('remove', 'noSpace');
                    $("#q17_1_text").val('');
                }
            });
        });

        $(function () {
            $("input[name='q22']").click(function () {
                if ($('#q22_6_id').is(":checked")) {
                    $("#q22_other").show();
                    $("#q22_text").rules('add', 'required');
                    $("#q22_text").rules('add', 'noSpace');
                } else {
                    $("#q22_other").hide();
                    $("#q22_text").rules('remove', 'required');
                    $("#q22_text").rules('remove', 'noSpace');
                    $("#q22_text").val('');
                }
            });
        });
        $(function () {
            $("input[name='q26']").click(function () {
                if ($('#q26_1_id').is(":checked")) {
                    $("#q26_other").show();
                    $("input[name='q26_1']").rules('add', 'required');
                } else {
                    $("#q26_other").hide();
                    $("input[name='q26_1']").prop("checked", false);
                    $("input[name='q26_1']").rules('remove', 'required');
                }
            });
        });
        $(function () {
            $("input[name='q27']").click(function () {
                if ($('#q27_1_id').is(":checked")) {
                    $("#q27_1_1_id").prop("readonly", false);
                    $("#q27_1_1_id").rules('add', 'required');
                    $("#q27_1_1_id").rules('add', 'noSpace');
                } else {
                    $("#q27_1_1_id").prop("readonly", true);
                    $("#q27_1_1_id").val('');
                    $("#q27_1_1_id").rules('remove', 'required');
                    $("#q27_1_1_id").rules('remove', 'noSpace');
                    $("#q27_1_1_id").valid();
                }
            });
        });
        $("input[name='q28_4']").prop("disabled", true);
        $(function () {
            $("#q28_4_text").prop("disabled", true);
            $("input[name='q28']").click(function () {
                let fields = "#q28_1_1_id, #q28_1_2_id, #q28_1_3_id, #q28_1_4_id, #q28_1_5_id";
                if ($('#q28_1_id').is(":checked")) {
                    $("input[name='q28_4']").prop("disabled", false);
                    $(fields).prop("readonly", false);
                    $(fields).each(function () {
                        $(this).rules('add', {
                            required: true,
                            noSpace: true
                        });
                    });
                } else {
                    $("input[name='q28_4']").prop("checked", false);
                    $("input[name='q28_4']").prop("disabled", true);

                    $("#q28_4_text").val('').prop("disabled", true);
                    $("#q28_4_other").hide();
                    $(fields).prop("readonly", true).val('');
                    $(fields).each(function () {
                        $(this).rules('remove', 'required noSpace');
                        $(this).valid();
                    });
                }
            });
        });
        $(function () {
            $("input[name='q28_4']").click(function () {
                if ($('#q28_4_4_id').is(":checked")) {
                    $("#q28_4_other").show();
                    $("#q28_4_text").rules('add', 'required');
                    $("#q28_4_text").rules('add', 'noSpace');
                    $("#q28_4_text").prop("disabled", false);
                } else {
                    $("#q28_4_other").hide();
                    $("#q28_4_text").rules('remove', 'required');
                    $("#q28_4_text").rules('remove', 'noSpace');
                    $("#q28_4_text").val('');
                }
            });
        });
        $(function () {
            $("input[name='q29']").click(function () {
                let fields = "#q29_1_1_id, #q29_1_2_id, #q29_1_3_id, #q29_1_4_id, #q29_1_5_id";
                if ($('#q29_1_id').is(":checked")) {
                    $(fields).prop("readonly", false);
                    $(fields).each(function () {
                        $(this).rules('add', {
                            required: true,
                            noSpace: true
                        });
                    });
                } else {
                    $(fields).prop("readonly", true).val('');
                    $(fields).each(function () {
                        $(this).rules('remove', 'required noSpace');
                        $(this).valid();
                    });
                }
            });
        });
        $(function () {
            $("input[name='q34']").click(function () {
                if ($('#q34_1_id').is(":checked")) {
                    $("#q34_other").show();
                    $("input[name='q34_1']").rules('add', 'required');
                } else {
                    $("#q34_other").hide();
                    $("#q34_1_other").hide();
                    $("input[name='q34_1']").prop("checked", false);
                    $("input[name='q34_1']").rules('remove', 'required');
                    $("#q34_1_text").rules('remove', 'required');
                    $("#q34_1_text").rules('remove', 'noSpace');
                    $("#q34_1_text").val('');
                }
            });
        });

        $(function () {
            $("input[name='q34_1']").click(function () {
                if ($('#q34_1_5_id').is(":checked")) {
                    $("#q34_1_other").show();
                    $("#q34_1_text").rules('add', 'required');
                    $("#q34_1_text").rules('add', 'noSpace');
                    $("#q34_1_text").prop("disabled", false);
                } else {
                    $("#q34_1_other").hide();
                    $("#q34_1_text").rules('remove', 'required');
                    $("#q34_1_text").rules('remove', 'noSpace');
                    $("#q34_1_text").val('');
                }
            });
        });

        $(function () {
            $("input[name='q35']").click(function () {
                if ($('#q35_1_id').is(":checked")) {
                    $("#q35_other").show();
                    $("#q35_text").rules('add', 'required');
                    $("#q35_text").rules('add', 'noSpace');
                    $("#q35_text").prop("disabled", false);
                } else {
                    $("#q35_other").hide();
                    $("#q35_text").rules('remove', 'required');
                    $("#q35_text").rules('remove', 'noSpace');
                    $("#q35_text").val('');
                }
            });
        });
        $(function () {
            $("input[name='q35']").click(function () {
                if ($('#q35_2_id').is(":checked")) {
                    $("#q35_1_other").show();
                    $("#q35_1_text").rules('add', 'required');
                    $("#q35_1_text").rules('add', 'noSpace');
                    $("#q35_1_text").prop("disabled", false);
                } else {
                    $("#q35_1_other").hide();
                    $("#q35_1_text").rules('remove', 'required');
                    $("#q35_1_text").rules('remove', 'noSpace');
                    $("#q35_1_text").val('');
                }
            });
        });
        $(function () {
            $('#q37_9_1_id').on('input', function () {
                if ($("#q37_9_1_id").val() !== "") {
                    $("#q37_9_2_id").prop('readonly', false);
                    $("#q37_9_3_id").prop('readonly', false);
                    $("#q37_9_2_id").rules('add', 'required');
                    $("#q37_9_3_id").rules('add', 'required');
                    $("#q37_9_3_id").rules('add', 'noSpace');
                } else {
                    $("#q37_9_2_id").rules('remove', 'required');
                    $("#q37_9_3_id").rules('remove', 'required');
                    $("#q37_9_3_id").rules('remove', 'noSpace');
                    $("#q37_9_2_id").val('');
                    $("#q37_9_3_id").val('');
                    $("#q37_9_2_id").prop('readonly', true);
                    $("#q37_9_3_id").prop('readonly', true);
                    $("#q37_9_2_id").valid();
                    $("#q37_9_3_id").valid();
                }
            });
        });

        $(function () {
            $("input[name='q38']").click(function () {
                if ($('#q38_1_id').is(":checked")) {
                    $("#q38_other").show();
                    $("#q38_1_1_id").rules('add', 'required');
                    $("#q38_1_2_id").rules('add', 'required');
                    $("#q38_1_3_id").rules('add', 'required');
                    $("#q38_1_4_id").rules('add', 'required');
                    $("#q38_1_5_id").rules('add', 'required');
                    $("#q38_1_6_id").rules('add', 'required');
                    $("#q38_other input:text").each(function () {
                        $(this).rules('add', 'noSpace');
                    });
                } else {
                    $("#q38_other").hide();
                    $("#q38_other input").each(function () {
                        $(this).rules("remove");
                        $(this).val("");
                    });
                }
            });
        });
    </script>

</body>
<script>
    function validateInput(input) {
        input.value = input.value.replace(/[^a-zA-Z]/g, '').substring(0, 3);
    }

    function escapeSelector(value) {
        return value.replace(/([ #;&,.+*~':"!^$[\]()=>|\/@])/g, '\\$1');
    }

    $.ajax({
        url: "{{ route('get-patient-added-data') }}",
        type: 'POST',
        data: {
            "_token": "{{ csrf_token() }}",
            patientNo: $('#iPatientNo').val()
        },
        success: function (response) {
            if (response !== '') {
                $("#formDataSubmit").attr('disabled', true);
                $('#q5_text,#q14_text,#q15_text,#q17_1_text,#q22_text,#q35_text,#q34_1_text,#q35_1_text')
                    .attr('disabled', true);
                $("input[name='q28_4'],input[name='q34_1'],input[name='q38'],input[name='q35']").prop(
                    "disabled", true);

                $("#q9_1_1_id,#q9_1_2_id,#q9_1_3_id").prop("readonly", true);
            }

            $.each(response, function (key, value) {
                var elements = document.getElementsByName(value.fieldname);
                elements.forEach(function (item) {
                    if (item.getAttribute("type") === 'radio') {
                        var escapedValue = escapeSelector(value.value);
                        $("input[name='" + escapeSelector(value.fieldname) + "'][value='" +
                            escapedValue + "']").prop('checked', true);
                        $('input[name="' + escapeSelector(value.fieldname) + '"]').attr(
                            "disabled", true);
                    } else if (item.tagName.toLowerCase() === "textarea") {
                        $("textarea[name='" + escapeSelector(value.fieldname) + "']")
                            .val(value.value).attr("disabled", true);
                    } else if (item.getAttribute("type") == 'checkbox') {
                        var escapedFieldname = escapeSelector(value.fieldname);
                        var escapedValue = escapeSelector(value.value);
                        $("input[name='" + escapedFieldname + "'][value='" + escapedValue +
                            "']").prop('checked', true);
                        $('input[name="' + escapedFieldname + '"]').attr("disabled", true);
                    } else {
                        $('#' + escapeSelector(value.fieldname)).val(value.value);
                        $('#' + escapeSelector(value.fieldname)).attr("readonly", true);
                    }
                });

                //q5 radio button other textarea
                var elements = document.getElementsByName(value.fieldname);
                if (value.fieldname == 'q5') {
                    let Treatmentnaivereceivedstringdata = value.value;
                    var data_array = Treatmentnaivereceivedstringdata.split(' - ');
                    if (data_array[0] == 'Other') {
                        $('#q5_6_id').prop('checked', true);
                        $('#q5_other').show();
                        $('#q5_text').val(data_array.slice(1).join(' - '));
                        $('textarea[name="q5_text"]').rules('add', 'required');
                        $('#q5_text').rules('add', 'noSpace');
                    }
                }

                // q9 split and set
                if (value.fieldname === 'q9') {
                    if (value.value.startsWith("Inpatient (IPD)")) {
                        $("#q9_2_id").prop("checked", true);
                        $("#q9_other").show();
                        var admission = value.value.split("(Date of Admission) - ")[1].split(
                            "(Date of Discharge)")[0].trim();
                        var discharge = value.value.split("(Date of Discharge) - ")[1].split(
                            "(Length of Stay")[0].trim();
                        var stay = value.value.split("(Length of Stay (days)) - ")[1].trim();
                        $("#q9_1_1_id").val(admission);
                        $("#q9_1_2_id").val(discharge);
                        $("#q9_1_3_id").val(stay);
                    } else {
                        $("#q9_1_id").prop("checked", true);
                    }
                }

                //q15 radio button other textarea
                var elements = document.getElementsByName(value.fieldname);
                if (value.fieldname == 'q15') {
                    let Treatmentnaivereceivedstringdata = value.value;
                    var data_array = Treatmentnaivereceivedstringdata.split(' - ');
                    if (data_array[0] == 'Other') {
                        $('#q15_7_id').prop('checked', true);
                        $('#q15_other').show();
                        $('#q15_text').val(data_array.slice(1).join(' - '));
                        $('textarea[name="q15_text"]').rules('add', 'required');
                        $('#q15_text').rules('add', 'noSpace');
                    }
                }

                //q17 radio button other textarea
                var elements = document.getElementsByName(value.fieldname);
                if (value.fieldname == 'q17_1') {
                    let Treatmentnaivereceivedstringdata = value.value;
                    var data_array = Treatmentnaivereceivedstringdata.split(' - ');
                    if (data_array[0] == 'Other') {
                        $('#q17_1_9_id').prop('checked', true);
                        $('#q17_1_other').show();
                        $('#q17_1_text').val(data_array.slice(1).join(' - '));
                        $('textarea[name="q17_1_text"]').rules('add', 'required');
                        $('#q17_1_text').rules('add', 'noSpace');
                    }
                }

                //q22 radio button other textarea
                var elements = document.getElementsByName(value.fieldname);
                if (value.fieldname == 'q22') {
                    let Treatmentnaivereceivedstringdata = value.value;
                    var data_array = Treatmentnaivereceivedstringdata.split(' - ');
                    if (data_array[0] == 'Other') {
                        $('#q22_6_id').prop('checked', true);
                        $('#q22_other').show();
                        $('#q22_text').val(data_array.slice(1).join(' - '));
                        $('textarea[name="q22_text"]').rules('add', 'required');
                        $('#q22_text').rules('add', 'noSpace');
                    }
                }

                // q26 split and set
                if (value.fieldname === 'q26') {

                    var parts = value.value.split(' - ');
                    var mainVal = parts[0].trim();
                    var subVal = parts[1] ? parts[1].trim() : "";

                    // main radio select
                    $("input[name='q26'][value='" + mainVal + "']").prop("checked", true);

                    if (mainVal === "Yes") {

                        // show sub options
                        $("#q26_other").show();

                        // sub radio select
                        if (subVal !== "") {
                            $("input[name='q26_1'][value='" + subVal + "']").prop("checked", true);
                        }

                    } else {

                        $("#q26_other").hide();

                    }
                }

                //q28 radio button other textarea
                var elements = document.getElementsByName(value.fieldname);
                if (value.fieldname == 'q28_4') {
                    let Treatmentnaivereceivedstringdata = value.value;
                    var data_array = Treatmentnaivereceivedstringdata.split(' - ');
                    if (data_array[0] == 'Other') {
                        $('#q28_4_4_id').prop('checked', true);
                        $('#q28_4_other').show();
                        $('#q28_4_text').val(data_array.slice(1).join(' - '));
                        $('textarea[name="q28_4_text"]').rules('add', 'required');
                        $('#q28_4_text').rules('add', 'noSpace');
                    }
                }

                // q34 split and set
                if (value.fieldname === 'q34') {
                    var parts = value.value.split(' - ');
                    $("input[name='q34'][value='" + parts[0] + "']").prop("checked", true);
                    if (parts[0] === "Yes") {
                        $("#q34_other").show();
                        if (parts[1]) {
                            $("input[name='q34_1'][value='" + parts[1] + "']").prop("checked",
                                true);
                        }
                        if (parts[1] === "Other") {
                            $("#q34_1_other").show();
                            $("#q34_1_text").val(parts[2]);
                        }
                    }
                }

                //q35 radio button other textarea
                var elements = document.getElementsByName(value.fieldname);
                if (value.fieldname == 'q35') {
                    let Treatmentnaivereceivedstringdata = value.value;
                    var data_array = Treatmentnaivereceivedstringdata.split(' - ');
                    if (data_array[0] == 'Oral Iron, specify') {
                        $('#q35_1_id').prop('checked', true);
                        $('#q35_other').show();
                        $('#q35_text').val(data_array.slice(1).join(' - '));
                        $('textarea[name="q35_text"]').rules('add', 'required');
                        $('#q35_text').rules('add', 'noSpace');
                    }
                }

                //q35 radio button other textarea
                var elements = document.getElementsByName(value.fieldname);
                if (value.fieldname == 'q35') {
                    let Treatmentnaivereceivedstringdata = value.value;
                    var data_array = Treatmentnaivereceivedstringdata.split(' - ');
                    if (data_array[0] == 'IV Iron, specify') {
                        $('#q35_2_id').prop('checked', true);
                        $('#q35_1_other').show();
                        $('#q35_1_text').val(data_array.slice(1).join(' - '));
                        $('textarea[name="q35_1_text"]').rules('add', 'required');
                        $('#q35_1_text').rules('add', 'noSpace');
                    }
                }



                if (value.fieldname.startsWith('q36_')) {
                    var row = value.fieldname.split('_')[1];
                    if (value.value && value.value !== '-') {
                        var cleanValue = value.value.replace(/\\\//g, '/');
                        var data = cleanValue.split('/');
                        data = data.map(v => v.trim());
                        for (var i = 0; i < 5; i++) {
                            $("#q36_" + row + "_" + (i + 1) + "_id").val(data[i] ? data[i] : "");
                        }
                    } else {
                        for (var i = 1; i <= 5; i++) {
                            $("#q36_" + row + "_" + i + "_id").val("");
                        }
                    }
                    $("[id^='q36_" + row + "_'][id$='_id']").prop("readonly", true);
                }

                // q38 check
                if (value.fieldname === 'q38') {
                    if (value.value === 'Yes') {
                        $("#q38_other").show();
                    } else {
                        $("#q38_other").hide();
                    }
                }

                // q38 rows split
                if (value.fieldname.startsWith('q38_')) {
                    var row = value.fieldname.split('_')[1];
                    if (value.value && value.value !== '-') {
                        var cleanValue = value.value.replace(/\\\//g, '/');
                        var data = cleanValue.split('/');
                        data = data.map(v => v.trim());
                        for (var i = 0; i < 6; i++) {
                            $("#q38_" + row + "_" + (i + 1) + "_id").val(data[i] ? data[i] : "");
                        }
                    } else {
                        for (var i = 1; i <= 6; i++) {
                            $("#q38_" + row + "_" + i + "_id").val("");
                        }
                    }
                    $("[id^='q38_" + row + "_'][id$='_id']").prop("readonly", true);
                }
            });

            $('input, textarea').each(function () {
                if ($(this).val() === '-') {
                    $(this).val('');
                }
            });
        }
    });


    $('.editpatientData').on('click', function () {
        $.ajax({
            url: "{{ route('get-patient-added-data') }}",
            type: 'POST',
            data: {
                "_token": "{{ csrf_token() }}",
                patientNo: $('#iPatientNo').val()
            },
            success: function (response) {
                $("#formDataSubmit").attr('disabled', false);
                $('#q5_text,#q14_text,#q15_text,#q17_1_text,#q22_text,#q35_text,#q34_1_text,#q35_1_text')
                    .attr('disabled', false);
                $("input[name='q28_4'],input[name='q34_1'],input[name='q38'],input[name='q35']")
                    .prop("disabled", false);
                $("[id^='q36_'][id$='_id']").prop("readonly", false);
                $("[id^='q38_'][id$='_id']").prop("readonly", false);
                $("#q27_1_1_id").prop("readonly", true);

                $.each(response, function (key, value) {
                    $('input[name="' + value.fieldname + '"]').attr("disabled", false);
                    var elements = document.getElementsByName(value.fieldname);
                    elements.forEach(function (item) {
                        if (item.getAttribute("type") === 'radio') {
                            $('input[name="' + value.fieldname + '"]').attr(
                                "disabled", false);
                        } else if (item.tagName.toLowerCase() === "textarea") {
                            $("textarea[name='" + value.fieldname + "']").attr(
                                "disabled", false);
                        } else {
                            $('#' + value.fieldname).attr("readonly", false);
                            $("#q3_1_id").attr('readonly', true);
                        }
                    });
                });
                $('input, textarea').each(function () {
                    if ($(this).val() === '-') {
                        $(this).val('');
                    }
                });

                let fieldsQ28 = "#q28_1_1_id, #q28_1_2_id, #q28_1_3_id, #q28_1_4_id, #q28_1_5_id";
                if ($('#q28_1_id').is(":checked")) {
                    $(fieldsQ28).prop("readonly", false);
                    $(fieldsQ28).each(function () {
                        $(this).rules('add', {
                            required: true,
                            noSpace: true
                        });
                    });
                } else {
                    $("input[name='q28_4']").prop("checked", false);
                    $("input[name='q28_4']").prop("disabled", true);
                    $("#q28_4_text").val('').prop("disabled", true);
                    $("#q28_4_other").hide();
                    $(fieldsQ28).prop("readonly", true).val('');
                    $(fieldsQ28).each(function () {
                        $(this).rules('remove');
                        $(this).valid();
                    });
                }

                let fieldsQ29 = "#q29_1_1_id, #q29_1_2_id, #q29_1_3_id, #q29_1_4_id, #q29_1_5_id";
                if ($('#q29_1_id').is(":checked")) {
                    $(fieldsQ29).prop("readonly", false);
                    $(fieldsQ29).each(function () {
                        $(this).rules('add', {
                            required: true,
                            noSpace: true
                        });
                    });
                } else {
                    $(fieldsQ29).prop("readonly", true).val('');
                    $(fieldsQ29).each(function () {
                        $(this).rules('remove', 'required noSpace');
                        $(this).valid();
                    });
                }

                if ($('#q27_1_id').is(":checked")) {
                    $("#q27_1_1_id").prop("readonly", false);
                    $("#q27_1_1_id").rules('add', 'required');
                    $("#q27_1_1_id").rules('add', 'noSpace');
                } else {
                    $("#q27_1_1_id").prop("readonly", true);
                    $("#q27_1_1_id").val('');
                    $("#q27_1_1_id").rules('remove', 'required');
                    $("#q27_1_1_id").rules('remove', 'noSpace');
                    $("#q27_1_1_id").valid();
                }

                if ($('#q28_4_4_id').is(":checked")) {
                    $("#q28_4_other").show();
                    $("#q28_4_text").rules('add', 'required');
                    $("#q28_4_text").rules('add', 'noSpace');
                    $("#q28_4_text").prop("disabled", false);
                } else {
                    $("#q28_4_other").hide();
                    $("#q28_4_text").rules('remove', 'required');
                    $("#q28_4_text").rules('remove', 'noSpace');
                    $("#q28_4_text").val('');
                }

                $("#q9_1_1_id,#q9_1_2_id,#q9_1_3_id").prop("readonly", true);
                if ($('#q9_2_id').is(":checked")) {
                    $("#q9_other").show();
                    $("#q9_1_1_id").rules('add', 'required');
                    $("#q9_1_2_id").rules('add', 'required');
                    $("#q9_1_3_id").rules('add', 'required');
                    $("#q9_1_3_id").rules('add', 'noSpace');
                    $("#q9_1_1_id,#q9_1_2_id,#q9_1_3_id").prop("readonly", false);
                } else {
                    $("#q9_other").hide();
                    $("#q9_1_1_id").rules('remove', 'required');
                    $("#q9_1_2_id").rules('remove', 'required');
                    $("#q9_1_3_id").rules('remove', 'required');
                    $("#q9_1_3_id").rules('remove', 'noSpace');
                    $("#q9_1_1_id,#q9_1_2_id,#q9_1_3_id").val('');
                    $("#q9_1_1_id,#q9_1_2_id,#q9_1_3_id").prop("readonly", true);
                }

                if ($("#q37_9_1_id").val() !== "") {
                    $("#q37_9_2_id").prop('readonly', false);
                    $("#q37_9_3_id").prop('readonly', false);
                    $("#q37_9_2_id").rules('add', 'required');
                    $("#q37_9_3_id").rules('add', 'required');
                    $("#q37_9_3_id").rules('add', 'noSpace');
                } else {
                    $("#q37_9_2_id").rules('remove', 'required');
                    $("#q37_9_3_id").rules('remove', 'required');
                    $("#q37_9_3_id").rules('remove', 'noSpace');
                    $("#q37_9_2_id").val('');
                    $("#q37_9_3_id").val('');
                    $("#q37_9_2_id").prop('readonly', true);
                    $("#q37_9_3_id").prop('readonly', true);
                    $("#q37_9_2_id").valid();
                    $("#q37_9_3_id").valid();
                }

                $("[id^='q36_'][id$='_2_id']").each(function () {
                    if ($(this).val() !== "") {
                        $(this).prop("disabled", false);
                        $(this).closest("tr").find("input[type='text']").prop("disabled",
                            false);
                    }
                });
                $("[id^='q38_'][id$='_2_id']").each(function () {
                    if ($(this).val() !== "") {
                        $(this).prop("disabled", false);
                        $(this).closest("tr").find("input[type='text']").prop("disabled",
                            false);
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
        return $.trim(value).length > 0 || value.length === 0;
    }, "Please enter valid text, not just spaces.");

    $('#validateForm').validate({
        ignore: ".ignore",
        rules: {
            q1_1_id: {
                required: true,
                noSpace: true
            },
            q2_1_id: {
                required: true,
                noSpace: true
            },
            q3_1_id: {
                required: true,
                noSpace: true
            },
            q5: {
                required: true
            },
            q6: {
                required: true
            },
            q7_1_id: {
                noSpace: true
            },
            q8_1_id: {
                required: true,
                noSpace: true
            },
            q9: {
                required: true
            },
            q10_1_id: {
                required: true,
                noSpace: true
            },
            q11: {
                required: true
            },
            q12_1_id: {
                noSpace: true
            },
            q13_1_id: {
                noSpace: true
            },
            q14: {
                required: true
            },
            q15: {
                required: true
            },
            q16_1_id: {
                required: true,
                noSpace: true
            },
            q17_1_id: {
                required: true,
                noSpace: true
            },
            q17_1: {
                required: true
            },
            q18: {
                required: true
            },
            q18_1: {
                required: true
            },
            q18_1_3_id: {
                noSpace: true
            },
            q18_2_1_id: {
                noSpace: true
            },
            q18_3_1_id: {
                noSpace: true
            },
            q19_1_id: {
                required: true,
                noSpace: true
            },
            q20_1_id: {
                required: true,
                noSpace: true
            },
            q21_1_id: {
                noSpace: true
            },
            q21_1_1_id: {
                required: true,
                noSpace: true
            },
            q22: {
                required: true
            },
            q22_1: {
                required: true
            },
            q23_1_id: {
                noSpace: true
            },
            q24_1_id: {
                noSpace: true
            },
            q25_1_id: {
                noSpace: true
            },
            q25_1: {
                required: true
            },
            q26: {
                required: true
            },
            q27: {
                required: true
            },
            q28: {
                required: true
            },
            q29: {
                required: true
            },
            q30: {
                required: true
            },
            q31: {
                required: true
            },
            q32: {
                required: true
            },
            q33: {
                required: true
            },
            q34: {
                required: true
            },
            q36_1_1_id: {
                noSpace: true
            },
            q36_1_2_id: {
                noSpace: true
            },
            q36_1_3_id: {
                noSpace: true
            },
            q36_1_4_id: {
                noSpace: true
            },
            q36_1_5_id: {
                noSpace: true
            },
            q36_2_1_id: {
                noSpace: true
            },
            q36_2_2_id: {
                noSpace: true
            },
            q36_2_3_id: {
                noSpace: true
            },
            q36_2_4_id: {
                noSpace: true
            },
            q36_2_5_id: {
                noSpace: true
            },
            q36_3_1_id: {
                noSpace: true
            },
            q36_3_2_id: {
                noSpace: true
            },
            q36_3_3_id: {
                noSpace: true
            },
            q36_3_4_id: {
                noSpace: true
            },
            q36_3_5_id: {
                noSpace: true
            },
            q36_4_1_id: {
                noSpace: true
            },
            q36_4_2_id: {
                noSpace: true
            },
            q36_4_3_id: {
                noSpace: true
            },
            q36_4_4_id: {
                noSpace: true
            },
            q36_4_5_id: {
                noSpace: true
            },
            q36_5_1_id: {
                noSpace: true
            },
            q36_5_2_id: {
                noSpace: true
            },
            q36_5_3_id: {
                noSpace: true
            },
            q36_5_4_id: {
                noSpace: true
            },
            q36_5_5_id: {
                noSpace: true
            },
            q37_1_2_id: {
                noSpace: true
            },
            q37_2_2_id: {
                noSpace: true
            },
            q37_3_2_id: {
                noSpace: true
            },
            q37_4_2_id: {
                noSpace: true
            },
            q37_5_2_id: {
                noSpace: true
            },
            q37_6_2_id: {
                noSpace: true
            },
            q37_6_1_2_id: {
                noSpace: true
            },
            q37_7_2_id: {
                noSpace: true
            },
            q37_8_2_id: {
                noSpace: true
            },
            q37_9_1_id: {
                noSpace: true
            },
            q38: {
                required: true
            }
        },
        messages: {},
        errorPlacement: function (error, element) {
            var placement = $(element).data('error');
            if (element.is("textarea")) {
                var parentDiv = element.closest('.textarea-error');
                parentDiv.append(error);
            } else if (element.is("select")) {
                var parentDiv = element.closest('.radio-group');
                parentDiv.after(error);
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
                    $(placement).append(error)
                } else {
                    error.insertAfter(element);
                }
            }
        },
        submitHandler: function (form) {
            $("#formDataSubmit").attr('disabled', true);
            var formData = new FormData($("#validateForm")[0]);

            //q5 radio button other textarea
            var Formerother = document.getElementById("q5_6_id");
            if (Formerother.checked) {
                formData.set('q5', 'Other - ' + $("#q5_text").val());
            }
            formData.delete('q5_text');

            //q9 radio button other textarea
            var Formerother = document.getElementById("q9_2_id");
            if (Formerother.checked) {
                formData.set('q9', 'Inpatient (IPD) - If IPD Setting (Date of Admission) - ' + $(
                    "#q9_1_1_id").val() + '(Date of Discharge) - ' + $("#q9_1_2_id").val() +
                    '(Length of Stay (days)) - ' + $("#q9_1_3_id").val());
            }
            formData.delete('q9_1_1_id');
            formData.delete('q9_1_2_id');
            formData.delete('q9_1_3_id');

            //q15 radio button other textarea
            var Formerother = document.getElementById("q15_7_id");
            if (Formerother.checked) {
                formData.set('q15', 'Other - ' + $("#q15_text").val());
            }
            formData.delete('q15_text');

            //q17 radio button other textarea
            var Formerother = document.getElementById("q17_1_9_id");
            if (Formerother.checked) {
                formData.set('q17_1', 'Other - ' + $("#q17_1_text").val());
            }
            formData.delete('q17_1_text');

            //q22 radio button other textarea
            var Formerother = document.getElementById("q22_6_id");
            if (Formerother.checked) {
                formData.set('q22', 'Other - ' + $("#q22_text").val());
            }
            formData.delete('q22_text');

            // q26 radio button with sub option
            var q26Yes = document.getElementById("q26_1_id");
            if (q26Yes.checked) {
                formData.set('q26', 'Yes - ' + $("input[name='q26_1']:checked").val());
            }
            formData.delete('q26_1');

            //q28 radio button other textarea
            var Formerother = document.getElementById("q28_4_4_id");
            if (Formerother.checked) {
                formData.set('q28_4', 'Other - ' + $("#q28_4_text").val());
            }
            formData.delete('q28_4_text');

            if ($("input[name='q28_4']:checked").length > 0) {
                formData.delete('q28_4_h');
            } else {
                formData.delete('q28_4');
            }


            // q34 radio
            var q34_val = $("input[name='q34']:checked").val();
            if (q34_val === "Yes") {
                var q34_1_val = $("input[name='q34_1']:checked").val();
                if (q34_1_val === "Other") {
                    formData.set("q34", q34_val + " - " + q34_1_val + " - " + $("#q34_1_text").val());
                } else if (q34_1_val) {
                    formData.set("q34", q34_val + " - " + q34_1_val);
                }
            } else if (q34_val) {
                formData.set("q34", q34_val);
            }
            formData.delete('q34_1');
            formData.delete('q34_1_text');

            if ($("input[name='q35']:checked").length > 0) {
                formData.delete('q35_h');
            } else {
                formData.delete('q35');
            }

            //q35 radio button other textarea
            var Formerother = document.getElementById("q35_1_id");
            if (Formerother.checked) {
                formData.set('q35', 'Oral Iron, specify - ' + $("#q35_text").val());
            }
            formData.delete('q35_text');

            //q35 radio button other textarea
            var Formerother = document.getElementById("q35_2_id");
            if (Formerother.checked) {
                formData.set('q35', 'IV Iron, specify - ' + $("#q35_1_text").val());
            }
            formData.delete('q35_1_text');

            for (let i = 1; i <= 5; i++) {
                let values = [];
                for (let j = 1; j <= 5; j++) {
                    let val = $("#q36_" + i + "_" + j + "_id").val();
                    values.push(val);
                    formData.delete("q36_" + i + "_" + j + "_id");
                }
                if (values.some(v => v !== "")) {
                    let mergedValue = values.join(" / ");
                    formData.set("q36_" + i + "_1_h", mergedValue);
                } else {
                    formData.set("q36_" + i + "_1_h", "-");
                }
            }

            for (let i = 1; i <= 6; i++) {
                let values = [];
                for (let j = 1; j <= 6; j++) {
                    let val = $("#q38_" + i + "_" + j + "_id").val();
                    values.push(val);
                    formData.delete("q38_" + i + "_" + j + "_id");
                }
                if (values.some(v => v !== "")) {
                    let mergedValue = values.join(" / ");
                    formData.set("q38_" + i + "_1_h", mergedValue);
                } else {
                    formData.set("q38_" + i + "_1_h", "-");
                }
            }

            for (var pair of formData.entries()) {
                if (pair[1] == '') {
                    formData.set(pair[0], '-');
                }
            }
            $.ajax({
                url: "{{ url('patient-formData') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                },
                dataType: "json",
                success: function (response) {

                    if (response == 1) {
                        $.notify("Data added successfully !", "success");
                        setTimeout(function () {
                            window.location = "{{ url('/contract') }}";
                        }, 700);
                    } else {
                        $.notify("Invalid Data Please Check!", "error");
                        $("#formDataSubmit").attr('disabled', false);
                    }
                }
            }); //ajax
        }
    });
</script>

</html>