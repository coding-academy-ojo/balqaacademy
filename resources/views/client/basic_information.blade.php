@extends('layouts.auth')
@section('title') Basic Information @endsection
@section('links')
@endsection
@section('main')
<section class="wizard-section">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<div class="form-wizard">
    <div class="d-flex align-items-center flex-column ">
        <div class="col-md-10  mt-4">
            <h3> Welcome! {{auth()->user()->email}} </h3>
            <!-- Alert Message -->
                    <h4>Almost <span class="orange-color">Done!</span></h4>
                <div class="card shadow rounded-3 border-0 mt-4">
    <div class="card-header bg-primary text-white text-center">
        <h4 class="mb-0">Registration Rules | شروط التسجيل</h4>
    </div>
    <div class="card-body px-4 py-3 ">
        <ul class="list-unstyled mb-0">
           <li class="mb-3 d-flex align-items-start">
                            <i class="bx bx-user-check text-primary mr-2 mt-1 fs-5"></i>
                            <span>
                                <strong>1. العمر: يجب أن يكون عمر المتقدم بين 18 و 35 سنة</strong><br>
                                <strong>Age Limit: Applicants must be between 18 and 35 years old</strong>
                            </span>
                        </li>

                        <!-- 2. المتطلبات التقنية والإنجليزية -->
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bx bx-book-open text-info mr-2 mt-1 fs-5"></i>
                            <span>
                                <strong>2. المتطلبات التقنية: اجتياز امتحان الإنجليزية وإتمام دورات HTML, CSS, JavaScript</strong><br>
                                <strong>Tech Requirements: Pass English assessment & complete HTML, CSS, JS courses</strong>
                            </span>
                        </li>

                        <!-- 3. التفرغ والالتزام -->
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bx bx-time-five text-warning mr-2 mt-1 fs-5"></i>
                            <span>
                                <strong>3. الالتزام: التفرغ الكامل للتدريب المكثف لمدة 4 أشهر</strong><br>
                                <strong>Commitment: Full-time commitment to the 4-month intensive training</strong>
                            </span>
                        </li>

                        <!-- 4. المنصة التعليمية -->
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bx bx-laptop text-success mr-2 mt-1 fs-5"></i>
                            <span>
                                <strong>4. المنصة التعليمية: التسجيل في منصة الكورسات الرسمية (coursat.orange.jo)</strong><br>
                                <strong>Course Platform: Register on the official portal (coursat.orange.jo)</strong>
                            </span>
                        </li>

                        <!-- 5. آلية القبول والمقاعد -->
                        <li class="mb-1 d-flex align-items-start">
                            <i class="bx bx-check-shield text-danger mr-2 mt-1 fs-5"></i>
                            <span>
                                <strong>5. آلية القبول: الاختيار بناءً على جودة الطلب وأداء المقابلة الشخصية</strong><br>
                                <strong>Selection: Admission is based on application quality & personal interview</strong>
                            </span>
                        </li>
        </ul>
    </div>
</div>
    @if (session('vaccination_deleted_by_admin') || auth()->user()->just_registered)
    <script>
        window.addEventListener('DOMContentLoaded', function () {
            var rulesModal = new bootstrap.Modal(document.getElementById('rulesModal'));
            rulesModal.show();
        });
    </script>
@endif

  <title>شروط التسجيل</title>

  <!-- Boosted CSS -->
  <link href="https://cdn.jsdelivr.net/npm/boosted@5.3.0/dist/css/boosted.min.css" rel="stylesheet">
</head>
<body>

<!-- Modal -->
<div class="modal fade" id="rulesModal" tabindex="-1" aria-labelledby="rulesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content shadow border-0 rounded-3">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="rulesModalLabel">شروط التسجيل | Registration Rules</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body px-4 py-3">

        {{-- ✅ هذا الجزء يظهر فقط عند حذف الشهادة --}}
        @if (session('vaccination_deleted_by_admin'))
            <div class="alert alert-danger">
                <p class="text-danger mb-0">
                    تم حذف شهادة الجامعة الخاصة بك من قِبل الإدارة، يرجى إعادة رفعها لإكمال ملفك.
                </p>
            </div>
            <hr>
        @endif

        {{-- ✅ هذا الجزء ثابت يظهر للجميع --}}
        <ul class="list-unstyled mb-0">
         <li class="mb-3 d-flex align-items-start">
                <span class="me-2 mt-1 text-primary fs-5">👤</span>
                <span>
                    <strong>1. العمر: يجب أن يكون عمر المتقدم بين 18 و 35 سنة</strong><br>
                    <strong>Age Limit: Applicants must be between 18 and 35 years old</strong>
                </span>
            </li>
            <li class="mb-3 d-flex align-items-start">
                <span class="me-2 mt-1 text-info fs-5">📖</span>
                <span>
                    <strong>2. المتطلبات التقنية: اجتياز امتحان الإنجليزية وإتمام دورات HTML, CSS, JavaScript</strong><br>
                    <strong>Tech Requirements: Pass English assessment & complete HTML, CSS, JS courses</strong>
                </span>
            </li>
            <li class="mb-3 d-flex align-items-start">
                <span class="me-2 mt-1 text-warning fs-5">⏰</span>
                <span>
                    <strong>3. الالتزام: التفرغ الكامل للتدريب المكثف لمدة 4 أشهر</strong><br>
                    <strong>Commitment: Full-time commitment to the 4-month intensive training</strong>
                </span>
            </li>
            <li class="mb-3 d-flex align-items-start">
                <span class="me-2 mt-1 text-success fs-5">💻</span>
                <span>
                    <strong>4. المنصة التعليمية: التسجيل في منصة الكورسات الرسمية (coursat.orange.jo)</strong><br>
                    <strong>Course Platform: Register on the official portal (coursat.orange.jo)</strong>
                </span>
            </li>
            <li class="mb-1 d-flex align-items-start">
                <span class="me-2 mt-1 text-danger fs-5">🤝</span>
                <span>
                    <strong>5. آلية القبول: الاختيار بناءً على جودة الطلب وأداء المقابلة الشخصية</strong><br>
                    <strong>Selection: Admission is based on application quality & personal interview</strong>
                </span>
            </li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">موافق</button>
      </div>
    </div>
  </div>
</div>


<!-- Boosted JS -->
<script src="https://cdn.jsdelivr.net/npm/boosted@5.3.0/dist/js/boosted.bundle.min.js"></script>

<!-- Auto Show Modal -->
<script>
  window.addEventListener('load', function () {
    const modalElement = document.getElementById('rulesModal');
    const modal = new boosted.Modal(modalElement);
    modal.show();

    // Close the modal when user clicks anywhere inside the modal
    modalElement.addEventListener('click', function () {
      modal.hide();
    });
  });
</script>







                     




                    <div class="card orange-border-color">

                        <div class="card-body">
                            <h5 class=""><span class="border mr-2 p-1"> step <span
                                            class="orange-color">3</span>/3 </span> Identification
                                Information </h5>
                            <hr class="col-sm-11"/>
                            <form class=" step1 " method="post" action="{{route('basic.info.step1.submit')}}"
                                  enctype="multipart/form-data">
                                <div class="row">

                                    @csrf
                                  
                                <form id="myForm">
 <div class="form-group col-lg-4 col-md-12 col-sm-12 mb-lg-0 pr-lg-1"> 
    <label for="identity_number" class="is-required">Id Number</label>
    <input 
      type="text" 
      name="identity_number" 
      id="identity_number" 
      class="form-control" 
      required 
      maxlength="10" 
      placeholder="Enter Your ID Number" 
      inputmode="numeric"
  value="{{ old('identity_number', $user->identity_number ?? '') }}"         autocomplete="off"
    >
    <div class="invalid-feedback">
      Please enter exactly 10 digits.
    </div>
</div>


</form>



   <script>
                        const identityInput = document.getElementById('identity_number');
                        const form = document.getElementById('myForm');

                        // منع إدخال أي شيء غير الأرقام + تقليم عند 10 أرقام
                        identityInput.addEventListener('input', function () {
                            this.value = this.value.replace(/\D/g, '');
                            if (this.value.length > 10) {
                            this.value = this.value.slice(0, 10);
                            }
                        });

                        // التحقق عند الإرسال
                        form.addEventListener('submit', function (e) {
                            const val = identityInput.value.trim();
                            if (!/^\d{10}$/.test(val)) {
                            e.preventDefault();
                            identityInput.classList.add('is-invalid');
                            identityInput.focus();
                            alert('Please enter exactly 10 digits for National Identity Number.');
                            } else {
                            identityInput.classList.remove('is-invalid');
                            }
                        });
                        </script>
                                    <div class="form-group col-lg-3 col-md-12 col-sm-12 country  mb-lg-0 pl-lg-1 ">
                                        <label for="country" class="is-required">Country</label>
                                        <select name="country"
                                                class="custom-select @error('country') is-invalid @enderror"
                                                id="country">
                                            <option value="">Select..</option>
                                            <option value="Afganistan">Afghanistan</option>
                                            <option value="Albania">Albania</option>
                                            <option value="Algeria">Algeria</option>
                                            <option value="American Samoa">American Samoa</option>
                                            <option value="Andorra">Andorra</option>
                                            <option value="Angola">Angola</option>
                                            <option value="Anguilla">Anguilla</option>
                                            <option value="Antigua & Barbuda">Antigua & Barbuda</option>
                                            <option value="Argentina">Argentina</option>
                                            <option value="Armenia">Armenia</option>
                                            <option value="Aruba">Aruba</option>
                                            <option value="Australia">Australia</option>
                                            <option value="Austria">Austria</option>
                                            <option value="Azerbaijan">Azerbaijan</option>
                                            <option value="Bahamas">Bahamas</option>
                                            <option value="Bahrain">Bahrain</option>
                                            <option value="Bangladesh">Bangladesh</option>
                                            <option value="Barbados">Barbados</option>
                                            <option value="Belarus">Belarus</option>
                                            <option value="Belgium">Belgium</option>
                                            <option value="Belize">Belize</option>
                                            <option value="Benin">Benin</option>
                                            <option value="Bermuda">Bermuda</option>
                                            <option value="Bhutan">Bhutan</option>
                                            <option value="Bolivia">Bolivia</option>
                                            <option value="Bonaire">Bonaire</option>
                                            <option value="Bosnia & Herzegovina">Bosnia & Herzegovina</option>
                                            <option value="Botswana">Botswana</option>
                                            <option value="Brazil">Brazil</option>
                                            <option value="British Indian Ocean Ter">British Indian Ocean Ter</option>
                                            <option value="Brunei">Brunei</option>
                                            <option value="Bulgaria">Bulgaria</option>
                                            <option value="Burkina Faso">Burkina Faso</option>
                                            <option value="Burundi">Burundi</option>
                                            <option value="Cambodia">Cambodia</option>
                                            <option value="Cameroon">Cameroon</option>
                                            <option value="Canada">Canada</option>
                                            <option value="Canary Islands">Canary Islands</option>
                                            <option value="Cape Verde">Cape Verde</option>
                                            <option value="Cayman Islands">Cayman Islands</option>
                                            <option value="Central African Republic">Central African Republic</option>
                                            <option value="Chad">Chad</option>
                                            <option value="Channel Islands">Channel Islands</option>
                                            <option value="Chile">Chile</option>
                                            <option value="China">China</option>
                                            <option value="Christmas Island">Christmas Island</option>
                                            <option value="Cocos Island">Cocos Island</option>
                                            <option value="Colombia">Colombia</option>
                                            <option value="Comoros">Comoros</option>
                                            <option value="Congo">Congo</option>
                                            <option value="Cook Islands">Cook Islands</option>
                                            <option value="Costa Rica">Costa Rica</option>
                                            <option value="Cote DIvoire">Cote DIvoire</option>
                                            <option value="Croatia">Croatia</option>
                                            <option value="Cuba">Cuba</option>
                                            <option value="Curaco">Curacao</option>
                                            <option value="Cyprus">Cyprus</option>
                                            <option value="Czech Republic">Czech Republic</option>
                                            <option value="Denmark">Denmark</option>
                                            <option value="Djibouti">Djibouti</option>
                                            <option value="Dominica">Dominica</option>
                                            <option value="Dominican Republic">Dominican Republic</option>
                                            <option value="East Timor">East Timor</option>
                                            <option value="Ecuador">Ecuador</option>
                                            <option value="Egypt">Egypt</option>
                                            <option value="El Salvador">El Salvador</option>
                                            <option value="Equatorial Guinea">Equatorial Guinea</option>
                                            <option value="Eritrea">Eritrea</option>
                                            <option value="Estonia">Estonia</option>
                                            <option value="Ethiopia">Ethiopia</option>
                                            <option value="Falkland Islands">Falkland Islands</option>
                                            <option value="Faroe Islands">Faroe Islands</option>
                                            <option value="Fiji">Fiji</option>
                                            <option value="Finland">Finland</option>
                                            <option value="France">France</option>
                                            <option value="French Guiana">French Guiana</option>
                                            <option value="French Polynesia">French Polynesia</option>
                                            <option value="French Southern Ter">French Southern Ter</option>
                                            <option value="Gabon">Gabon</option>
                                            <option value="Gambia">Gambia</option>
                                            <option value="Georgia">Georgia</option>
                                            <option value="Germany">Germany</option>
                                            <option value="Ghana">Ghana</option>
                                            <option value="Gibraltar">Gibraltar</option>
                                            <option value="Great Britain">Great Britain</option>
                                            <option value="Greece">Greece</option>
                                            <option value="Greenland">Greenland</option>
                                            <option value="Grenada">Grenada</option>
                                            <option value="Guadeloupe">Guadeloupe</option>
                                            <option value="Guam">Guam</option>
                                            <option value="Guatemala">Guatemala</option>
                                            <option value="Guinea">Guinea</option>
                                            <option value="Guyana">Guyana</option>
                                            <option value="Haiti">Haiti</option>
                                            <option value="Hawaii">Hawaii</option>
                                            <option value="Honduras">Honduras</option>
                                            <option value="Hong Kong">Hong Kong</option>
                                            <option value="Hungary">Hungary</option>
                                            <option value="Iceland">Iceland</option>
                                            <option value="Indonesia">Indonesia</option>
                                            <option value="India">India</option>
                                            <option value="Iran">Iran</option>
                                            <option value="Iraq">Iraq</option>
                                            <option value="Ireland">Ireland</option>
                                            <option value="Isle of Man">Isle of Man</option>
                                            <option value="Italy">Italy</option>
                                            <option value="Jamaica">Jamaica</option>
                                            <option value="Japan">Japan</option>
                                            {{--   <option value="Jordan">Jordan</option>--}}
                                            <option value="Kazakhstan">Kazakhstan</option>
                                            <option value="Kenya">Kenya</option>
                                            <option value="Kiribati">Kiribati</option>
                                            <option value="Korea North">Korea North</option>
                                            <option value="Korea Sout">Korea South</option>
                                            <option value="Kuwait">Kuwait</option>
                                            <option value="Kyrgyzstan">Kyrgyzstan</option>
                                            <option value="Laos">Laos</option>
                                            <option value="Latvia">Latvia</option>
                                            <option value="Lebanon">Lebanon</option>
                                            <option value="Lesotho">Lesotho</option>
                                            <option value="Liberia">Liberia</option>
                                            <option value="Libya">Libya</option>
                                            <option value="Liechtenstein">Liechtenstein</option>
                                            <option value="Lithuania">Lithuania</option>
                                            <option value="Luxembourg">Luxembourg</option>
                                            <option value="Macau">Macau</option>
                                            <option value="Macedonia">Macedonia</option>
                                            <option value="Madagascar">Madagascar</option>
                                            <option value="Malaysia">Malaysia</option>
                                            <option value="Malawi">Malawi</option>
                                            <option value="Maldives">Maldives</option>
                                            <option value="Mali">Mali</option>
                                            <option value="Malta">Malta</option>
                                            <option value="Marshall Islands">Marshall Islands</option>
                                            <option value="Martinique">Martinique</option>
                                            <option value="Mauritania">Mauritania</option>
                                            <option value="Mauritius">Mauritius</option>
                                            <option value="Mayotte">Mayotte</option>
                                            <option value="Mexico">Mexico</option>
                                            <option value="Midway Islands">Midway Islands</option>
                                            <option value="Moldova">Moldova</option>
                                            <option value="Monaco">Monaco</option>
                                            <option value="Mongolia">Mongolia</option>
                                            <option value="Montserrat">Montserrat</option>
                                            <option value="Morocco">Morocco</option>
                                            <option value="Mozambique">Mozambique</option>
                                            <option value="Myanmar">Myanmar</option>
                                            <option value="Nambia">Nambia</option>
                                            <option value="Nauru">Nauru</option>
                                            <option value="Nepal">Nepal</option>
                                            <option value="Netherland Antilles">Netherland Antilles</option>
                                            <option value="Netherlands">Netherlands (Holland, Europe)</option>
                                            <option value="Nevis">Nevis</option>
                                            <option value="New Caledonia">New Caledonia</option>
                                            <option value="New Zealand">New Zealand</option>
                                            <option value="Nicaragua">Nicaragua</option>
                                            <option value="Niger">Niger</option>
                                            <option value="Nigeria">Nigeria</option>
                                            <option value="Niue">Niue</option>
                                            <option value="Norfolk Island">Norfolk Island</option>
                                            <option value="Norway">Norway</option>
                                            <option value="Oman">Oman</option>
                                            <option value="Pakistan">Pakistan</option>
                                            <option value="Palau Island">Palau Island</option>
                                            <option value="Palestine">Palestine</option>
                                            <option value="Panama">Panama</option>
                                            <option value="Papua New Guinea">Papua New Guinea</option>
                                            <option value="Paraguay">Paraguay</option>
                                            <option value="Peru">Peru</option>
                                            <option value="Phillipines">Philippines</option>
                                            <option value="Pitcairn Island">Pitcairn Island</option>
                                            <option value="Poland">Poland</option>
                                            <option value="Portugal">Portugal</option>
                                            <option value="Puerto Rico">Puerto Rico</option>
                                            <option value="Qatar">Qatar</option>
                                            <option value="Republic of Montenegro">Republic of Montenegro</option>
                                            <option value="Republic of Serbia">Republic of Serbia</option>
                                            <option value="Reunion">Reunion</option>
                                            <option value="Romania">Romania</option>
                                            <option value="Russia">Russia</option>
                                            <option value="Rwanda">Rwanda</option>
                                            <option value="St Barthelemy">St Barthelemy</option>
                                            <option value="St Eustatius">St Eustatius</option>
                                            <option value="St Helena">St Helena</option>
                                            <option value="St Kitts-Nevis">St Kitts-Nevis</option>
                                            <option value="St Lucia">St Lucia</option>
                                            <option value="St Maarten">St Maarten</option>
                                            <option value="St Pierre & Miquelon">St Pierre & Miquelon</option>
                                            <option value="St Vincent & Grenadines">St Vincent & Grenadines</option>
                                            <option value="Saipan">Saipan</option>
                                            <option value="Samoa">Samoa</option>
                                            <option value="Samoa American">Samoa American</option>
                                            <option value="San Marino">San Marino</option>
                                            <option value="Sao Tome & Principe">Sao Tome & Principe</option>
                                            <option value="Saudi Arabia">Saudi Arabia</option>
                                            <option value="Senegal">Senegal</option>
                                            <option value="Seychelles">Seychelles</option>
                                            <option value="Sierra Leone">Sierra Leone</option>
                                            <option value="Singapore">Singapore</option>
                                            <option value="Slovakia">Slovakia</option>
                                            <option value="Slovenia">Slovenia</option>
                                            <option value="Solomon Islands">Solomon Islands</option>
                                            <option value="Somalia">Somalia</option>
                                            <option value="South Africa">South Africa</option>
                                            <option value="Spain">Spain</option>
                                            <option value="Sri Lanka">Sri Lanka</option>
                                            <option value="Sudan">Sudan</option>
                                            <option value="Suriname">Suriname</option>
                                            <option value="Swaziland">Swaziland</option>
                                            <option value="Sweden">Sweden</option>
                                            <option value="Switzerland">Switzerland</option>
                                            <option value="Syria">Syria</option>
                                            <option value="Tahiti">Tahiti</option>
                                            <option value="Taiwan">Taiwan</option>
                                            <option value="Tajikistan">Tajikistan</option>
                                            <option value="Tanzania">Tanzania</option>
                                            <option value="Thailand">Thailand</option>
                                            <option value="Togo">Togo</option>
                                            <option value="Tokelau">Tokelau</option>
                                            <option value="Tonga">Tonga</option>
                                            <option value="Trinidad & Tobago">Trinidad & Tobago</option>
                                            <option value="Tunisia">Tunisia</option>
                                            <option value="Turkey">Turkey</option>
                                            <option value="Turkmenistan">Turkmenistan</option>
                                            <option value="Turks & Caicos Is">Turks & Caicos Is</option>
                                            <option value="Tuvalu">Tuvalu</option>
                                            <option value="Uganda">Uganda</option>
                                            <option value="United Kingdom">United Kingdom</option>
                                            <option value="Ukraine">Ukraine</option>
                                            <option value="United Arab Erimates">United Arab Emirates</option>
                                            <option value="United States of America">United States of America</option>
                                            <option value="Uraguay">Uruguay</option>
                                            <option value="Uzbekistan">Uzbekistan</option>
                                            <option value="Vanuatu">Vanuatu</option>
                                            <option value="Vatican City State">Vatican City State</option>
                                            <option value="Venezuela">Venezuela</option>
                                            <option value="Vietnam">Vietnam</option>
                                            <option value="Virgin Islands (Brit)">Virgin Islands (Brit)</option>
                                            <option value="Virgin Islands (USA)">Virgin Islands (USA)</option>
                                            <option value="Wake Island">Wake Island</option>
                                            <option value="Wallis & Futana Is">Wallis & Futana Is</option>
                                            <option value="Yemen">Yemen</option>
                                            <option value="Zaire">Zaire</option>
                                            <option value="Zambia">Zambia</option>
                                            <option value="Zimbabwe">Zimbabwe</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-6 col-md-12 col-sm-12 ">
                                        <label class=" is-required " for="ar_first_name">Date Of Birth</label>
                                        <div class="flexDirection d-flex justify-content-between bod-error-msg">
                                            <select
                                                    class="px-0 form-control mr-1 year @error('year') is-invalid @enderror"
                                                    name="year" oninput="validateForm()"
                                                    id="year" required>
                                           <option value="">Year</option>
@for($year = 1950 ; $year <= 2021 ; $year++)
    <option value="{{ $year }}"
        @if (old('year', $user->year ?? '') == $year) selected @endif>
        {{ $year }}
    </option>
@endfor
                                            </select>
                                       <select
    class="px-0 form-control mr-1 month @error('month') is-invalid @enderror"
    name="month" id="month" required>
    <option value="">Month</option>

    @php
        $months = [
            'january', 'february', 'march', 'april', 'may', 'june',
            'july', 'august', 'september', 'october', 'november', 'december'
        ];
        $selectedMonth = old('month', $user->month ?? '');
    @endphp

    @foreach ($months as $month)
        <option value="{{ $month }}" @if ($selectedMonth == $month) selected @endif>
            {{ ucfirst($month) }}
        </option>
    @endforeach
</select>

                                        <select class="px-0 form-control day @error('day') is-invalid @enderror"
        name="day" id="day" required>
    <option value="">Day</option>

    @php
        $selectedDay = old('day', $user->day ?? '');
    @endphp

    @for ($day = 1; $day <= 31; $day++)
        @php
            $formattedDay = str_pad($day, 2, '0', STR_PAD_LEFT);
        @endphp
        <option value="{{ $formattedDay }}" @if ($selectedDay == $formattedDay) selected @endif>
            {{ $day }}
        </option>
    @endfor
</select>

                                        </div>
                                    </div>
                                    <div id="">
                                        <div class="form-group col-lg-12 mb-1" id="en-name">
                                            <div class="row">
                                                <label class="col-md-12 is-required" for="en_first_name">Name in
                                                    English</label>
                                                <div
                                                        class="flexDirection col-md-12 d-flex justify-content-between">
                                                    <input name="en_first_name" type="text"
                                                           class="form-control mr-2 en_name1  @error('en_first_name') is-invalid @enderror "
                                                           placeholder="First name" id="en_first_name"
                                                           required
                                                           value="{{ old('en_first_name', $user->en_first_name ?? '') }}">
                                                    <input name="en_second_name" type="text"
                                                           class="form-control mr-2 en_name2 @error('en_second_name') is-invalid @enderror "
                                                           placeholder="Second name" id="en_second_name"
                                                           required
                                                           value="{{old('en_second_name', $user->en_second_name ?? '')}}">
                                                    <input name="en_third_name" type="text"
                                                           class="form-control  mr-2 en_name3  @error('en_third_name') is-invalid @enderror "
                                                           placeholder="Third name" id="en_third_name"
                                                           required
                                                           value="{{old('en_third_name', $user->en_third_name ?? '')}}">
                                                    <input name="en_last_name" type="text"
                                                           class="form-control mr-2  en_name4  @error('en_last_name') is-invalid @enderror "
                                                           placeholder="Last name" id="en_family_name"
                                                           required
                                                           value="{{old('en_last_name', $user->en_last_name ?? '')}}"/>
                                                </div>
                                            </div>
                                            <small class=" my-2">
                                                The name must be the same as written in the
                                                Id Card\ Document, and in case it is accepted, we
                                                will certify it with the graduation certificate
                                            </small>
                                        </div>
                                        <div class="form-group col-lg-12  " id="ar-name">
                                            <div class="row ">
                                                <label class="col-md-12  is-required text-right"
                                                       for="ar_first_name">الاسم باللغة العربية</label>
                                                <div
                                                        class="flexDirectionArabic col-md-12  d-flex justify-content-between">
                                                    <input name="ar_first_name" type="text"
                                                           class="form-control mr-2 text-right ar_name1  @error('ar_first_name') is-invalid @enderror "
                                                           placeholder=" الاسم الأول " id="ar_first_name"
                                                           required
                                                           title="الرجاء ادخال الإسم باللغة العربية"
                                                           value="{{old('ar_first_name',$user->ar_first_name ?? '')}}"/>
                                                    <p class="d-none emsg">Test</p>
                                                    <input name="ar_second_name" type="text"
                                                           class="form-control mr-2 text-right ar_name2  @error('ar_second_name') is-invalid @enderror "
                                                           placeholder="اسم الأب" id="ar_second_name"
                                                           required
                                                           title="الرجاء ادخال الإسم باللغة العربية"
                                                           value="{{old('ar_second_name',$user->ar_second_name ?? '')}}"/>
                                                    <input name="ar_third_name" type="text"
                                                           class="form-control mr-2 text-right ar_name3  @error('ar_third_name') is-invalid @enderror "
                                                           placeholder="اسم الجد" id="ar_third_name"
                                                           title="الرجاء ادخال الإسم باللغة العربية"
                                                           value="{{old('ar_third_name',$user->ar_third_name ?? '')}}"/>
                                                    <input name="ar_last_name" type="text"
                                                           class="form-control mr-2  text-right ar_name4  @error('ar_last_name') is-invalid @enderror "
                                                           placeholder="العائلة" id="ar_family_name"
                                                           required
                                                           title="الرجاء ادخال الإسم باللغة العربية"
                                                           value="{{old('ar_last_name',$user->ar_last_name ?? '')}}"/>


                                                </div>
                                            </div>
                                            <small class="my-2 text-right">
                                                الاسم المدخل يجب ان يكون كما هو مكتوب في بطاقة الأحوال المدنية/
                                                الوثيقة وفي حالة القبول, سوف يتم توثيقه في شهادة التخرج
                                            </small>
                                        </div>
                                    </div>
                                    <div class="form-group col-12 mb-lg-3 ">
                                        <div class="row">
                                            <div class="col-6">
                                                <label for="gender" class="is-required">Gender</label>
                                                <select name="gender"
                                                        class="custom-select @error('gender') is-invalid @enderror"
                                                        id="gender"
                                                        required>
                                                   <option value="" @if (old('gender', $user->gender ?? '') === '') selected @endif> Select.. </option>
<option value="1" @if (old('gender', $user->gender ?? '') === 1) selected @endif> Male </option>
<option value="0" @if (old('gender', $user->gender ?? '') === 0) selected @endif> Female </option>

                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <label for="Martial Status" class="is-required">Martial Status</label>
                                                <select name="martial_status"
                                                        class="custom-select @error('martial_status') is-invalid @enderror"
                                                        id="martial_status" required>
                                                   <option value="" @if (old('martial_status', $user->martial_status ?? '') === '') selected @endif> Select.. </option>
<option value="single" @if (old('martial_status', $user->martial_status ?? '') === 'single') selected @endif> Single </option>
<option value="married" @if (old('martial_status', $user->martial_status ?? '') === 'married') selected @endif> Married </option>
                          </select>
                                            </div>

                                        </div>

                                    </div>


                                    <!--                                    <div class="form-group">
                                                                            <label class="is_required">Academy Location</label>
                                                                            <select name="academy_location" class="custom-select" required>
                                                                                <option value="">Select..</option>
                                                                                <option value="zarqa">Zarqa</option>
                                                                                <option value="balqa">Balqa</option>
                                                                            </select>


                                                                        </div>-->

                                                          <div class="row px-3">
    <div class="col-12">
        <div class="form-group">
            <label for="personal_img" class="is-required">Personal Image - الصوره الشخصيه</label>

            {{-- Show current image if exists --}}
            @if(isset($user) && $user->personal_img)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $user->personal_img) }}"
                         alt="Personal Image"
                         style="max-height: 150px; border-radius: 8px;">
                </div>
            @endif

            <div class="custom-file" style="margin-bottom: 50px !important;">
                <input type="file"
                       class="custom-file-input @error('personal_img') is-invalid @enderror"
                       id="personal_img"
                       name="personal_img"
                       onchange="updateFileName(this)">
                       
                <label class="custom-file-label is-required" for="personal_img">
                    Upload your personal image |  قم برفع صورة شخصية 
                </label>

                @error('personal_img')
                <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror

                <span class="form-text small text-muted" id="helpTextFile">
                    (.jpg, .jpeg, .png) — Make sure image size is less than 2MB
                </span>
            </div>
        </div>
    </div>
</div>
<script>
    function updateFileName(input) {
        var fileName = input.files[0]?.name;
        if (fileName) {
            input.nextElementSibling.innerText = fileName;
        }
    }
</script>
              
<div class="col-12">
    <div class="form-group">
        <label for="id_img" class="is-required">ID Image | صوره الهوية</label>

        {{-- Show current image if exists --}}
        @if(isset($user) && $user->id_img)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $user->id_img) }}"
                     alt="ID Image"
                     style="max-height: 150px; border-radius: 8px;">
            </div>
        @endif

        <div class="custom-file" style="margin-bottom: 50px !important;">
            <input type="file"
                   class="custom-file-input @error('id_img') is-invalid @enderror"
                   id="id_img"
                   name="id_img"
                   onchange="updateFileName(this)"
                   accept=".jpg,.jpeg,.png">

            <label class="custom-file-label is-required" for="id_img">
                Upload image for your id card (front-side)|قم برفع صورة الهوية (الوجه الأمامي)
            </label>

            @error('id_img')
            <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror

            <span class="form-text small text-muted" id="helpTextFile">
                (.jpg, .jpeg, .png) — Make sure image size is less than 2MB
            </span>
        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        if (input.files.length > 0) {
            const fileName = input.files[0].name;
            input.nextElementSibling.innerText = fileName;
        }
    }
</script>

                                                <div class="col-12">
    <div class="form-group">
        <label for="vaccination_img" class="">University Certificate Image | شهادة الجامعة</label>

        {{-- Show current certificate if exists --}}
        @if(isset($user) && $user->vaccination_img)
            <div class="mb-2">
                @php
                    $ext = pathinfo($user->vaccination_img, PATHINFO_EXTENSION);
                @endphp

                @if(in_array(strtolower($ext), ['pdf']))
                    <a href="{{ asset('storage/' . $user->vaccination_img) }}" target="_blank" class="btn btn-outline-primary">
                        View Current PDF
                    </a>
                @else
                    <img src="{{ asset('storage/' . $user->vaccination_img) }}" 
                         alt="University Certificate" 
                         style="max-height: 150px; border-radius: 8px;">
                @endif
            </div>
        @endif

        <div class="custom-file" style="margin-bottom: 50px !important;">
            <input type="file"
                   class="custom-file-input @error('vaccination_img') is-invalid @enderror"
                   id="vaccination_img"
                   name="vaccination_img"
                   accept=".pdf,.jpg,.jpeg,.png"
                   onchange="updateFileName(this)">

            <label class="custom-file-label is-required" for="vaccination_img">
                Upload your University certificate | قم برفع شهادة الجامعة
            </label>

            @error('vaccination_img')
            <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
            </span>
            @enderror

            <span class="form-text small text-muted" id="helpTextFile">
                (pdf, .jpg, .jpeg, .png) — Make sure file size is less than 2MB
            </span>
        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        if (input.files.length > 0) {
            const fileName = input.files[0].name;
            input.nextElementSibling.innerText = fileName;
        }
    }
</script>




                                                                            <!-- <p class="text-danger font-weight-bold">
                                        لاستكمال الاوراق المطلوبة للانضمام لأكاديمية البرمجة من أورنج، يرجى تزويدنا بكشف ضمان اجتماعي، 
                                        وذلك من خلال زيارة أقرب فرع للضمان الاجتماعي وإصدار الكشف، 
                                        أو إصداره إلكترونياً من خلال الدليل الموضح في الرابط التالي:
                                        <a href="https://tinyurl.com/2wfftxu9" target="_blank">https://tinyurl.com/2wfftxu9</a>
                                    </p> -->

                                 <div class="col-12">
    <!-- <div class="form-group">
        <label for="social_security_img" class="is-required">Social Security File | ملف الضمان الاجتماعي</label>

        {{-- Show current file if exists --}}
        @if(isset($user) && $user->social_security_img)
            <div class="mb-2">
                @php
                    $ext = pathinfo($user->social_security_img, PATHINFO_EXTENSION);
                @endphp

                @if(in_array(strtolower($ext), ['pdf']))
                    <a href="{{ asset('storage/' . $user->social_security_img) }}" target="_blank" class="btn btn-outline-primary">
                        View Current PDF
                    </a>
                @else
                    <img src="{{ asset('storage/' . $user->social_security_img) }}" 
                         alt="Social Security Image" 
                         style="max-height: 150px; border-radius: 8px;">
                @endif
            </div>
        @endif

        <div class="custom-file pb-3" style="margin-bottom: 50px !important;">
            <input type="file"
                   class="custom-file-input @error('social_security_img') is-invalid @enderror"
                   id="social_security_img"
                   name="social_security_img"
                   accept=".pdf,.jpg,.jpeg,.png"
                   onchange="updateFileName(this)">

            <label class="custom-file-label is-required" for="social_security_img">
                Upload your Social Security File| قم برفع ملف الضمان الاجتماعي
            </label>

            @error('social_security_img')
                <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror

            <span class="form-text small text-muted" id="helpTextFile">
                (.jpg, .jpeg, .png, .pdf) — Make sure image size less than 2MB
            </span>
        </div>
    </div> -->
</div>

<script>
    function updateFileName(input) {
        if (input.files.length > 0) {
            const fileName = input.files[0].name;
            input.nextElementSibling.innerText = fileName;
        }
    }
</script>



                                    <div role="navigation" aria-label="Pagination example">
                                        <ul class="pagination float-right mb-0">
                                            <li class="page-item "><a class="btn btn-secondary "
                                                                      href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">Cancel</a>
                                            </li>
                                            <li class="page-item ">
                                                <button class="basic-info-save1 btn btn-primary ml-3 validate-regex">
                                                    Save &
                                                    Continue
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                  class="d-none">
                @csrf
            </form>
        </div>
    </section>
@endsection
@section('script')
    <script>

        $('.country').hide();
        $('#nationality').change(function () {
            let nationality = $(this).val();
            if (nationality == '0') {
                $('.country').show();
            } else {
                $('.country').hide();
            }
        });
        @if( old('nationality') == '0')
        $('.country').show();
        @endif
    </script>
@endsection
    