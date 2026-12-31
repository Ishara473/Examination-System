<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 42px 60px 30px 60px; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13.33px;
            line-height: 1.1;
            color: #000;
        }
        table { width: 100%; border-collapse: collapse; }
        .tac { text-align: center; }
        .no-break { page-break-inside: avoid; }

        .header-table td { padding: 0; vertical-align: top; }
        .uni-title { font-size: 16px; line-height: 1.45; }
        .uni-title .small { font-size: 14.67px; }
        .doc-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 4px 0 10px 0;
        }
        .candidate-table td { padding: 0 0 8px 0; vertical-align: top; }
        .blue-divider { border-bottom: 3px solid #4f81bd; margin: 0 -4px 12px -4px; }

        .section-heading { font-weight: bold; margin: 0 0 7px 0; }
        .instructions-table { margin-bottom: 8px; }
        .instructions-table td {
            padding: 0 0 6px 0;
            text-align: justify;
            vertical-align: top;
            line-height: 1.2;
        }

        .bordered th, .bordered td { border: 1px solid #000; }
        .courses-table th, .courses-table td {
            padding: 0 6px;
            height: 19.5px;
            font-size: 12px;
            text-align: left;
            vertical-align: middle;
        }
        .courses-table th { background: #e9e9e9; padding: 3px 6px; }

        .issue-table { margin: 12px 0 10px 0; }
        .issue-table td { padding: 0; vertical-align: middle; }

        .dotted-line {
            display: inline-block;
            border-bottom: 1px dotted #000;
            height: 12px;
        }
        .attestation-box {
            border: 1px solid #4f81bd;
            border-radius: 24px;
            padding: 12px 16px 20px 16px;
            margin: 0 -10px;
        }
        .attestation-title {
            text-align: center;
            font-weight: bold;
            font-size: 14.67px;
            margin-bottom: 14px;
        }
        .attestation-line { margin-bottom: 18.5px; line-height: 1.3; }

        .attendance-title {
            text-align: center;
            font-size: 18.67px;
            font-weight: bold;
            margin: 20px 0 14px 0;
        }
        .attendance-meta td { padding: 0 0 10px 0; }
        .attendance-note { margin-bottom: 10px; line-height: 1.3; }
        .attendance-table th, .attendance-table td { font-size: 12px; padding: 0 8px; }
        .attendance-table th { text-align: left; vertical-align: middle; padding: 3px 8px; height: 28px; background: #e9e9e9; }
        .attendance-table td { height: 27.5px; }
    </style>
</head>
<body>
    @foreach($data as $student)
        @if(!$loop->first)
            <div style="page-break-before: always;"></div>
        @endif

        {{-- Page 1: Examination Admission Card --}}
        <table class="header-table">
            <tr>
                <td style="width: 101px; padding-left: 21px;">
                    <img src="{{public_path('images/logo.png')}}" style="height: 88px;">
                </td>
                <td class="uni-title">
                    RAJARATA UNIVERSITY OF SRI LANKA<br/>
                    FACULTY OF AGRICULTURE<br/>
                    <span class="small">Bachelor of Science Honours in Agriculture Degree Programme</span><br/>
                    <span class="small">@if($type=='P')Year {{$exam['year']}} @endif Semester {{$exam['semester']}} Examination &ndash; {{$exam['period']}}</span>
                </td>
            </tr>
        </table>

        <div class="doc-title">EXAMINATION ADMISSION CARD</div>

        <table class="candidate-table">
            <tr>
                <td style="width: 70%; padding-right: 10px;">Name of Candidate: {{$student['full_name']}}</td>
                <td style="width: 30%;">Index Number: {{$student['indexno']}}</td>
            </tr>
        </table>
        <div class="blue-divider"></div>

        <div class="section-heading">INSTRUCTIONS TO CANDIDATES</div>
        <table class="instructions-table">
            <tr><td style="width: 18px;">1.</td><td>Report outside the examination hall at least 15 minutes before the commencement of each examination.</td></tr>
            <tr><td>2.</td><td>Present this admission card together with the Student Record Book or Student Identity Card to gain admission to the examination hall.</td></tr>
            <tr><td>3.</td><td>Do not bring unauthorized materials or electronic devices into the examination hall.</td></tr>
            <tr><td>4.</td><td>All signatures shall be made in blue or black ink.</td></tr>
            <tr><td>5.</td><td>Comply with the instructions of the Supervisor and Invigilators. Failure to comply may result in action in accordance with University examination regulations.</td></tr>
        </table>

        <div class="section-heading">COURSES REGISTERED FOR EXAMINATION</div>
        @php $rows = 0; @endphp
        <table class="bordered courses-table">
            <thead>
                <tr>
                    <th style="width: 14%;">Course Code</th>
                    <th style="width: 71%;">Course Title</th>
                    <th style="width: 15%;">Eligibility</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($student['subjects'] as $key => $status)
                    @if(isset($subjects[$key]))
                    @php $rows++; @endphp
                    <tr>
                        <td>{{$subjects[$key]['code']}}</td>
                        <td>{{$subjects[$key]['name']}}</td>
                        <td>{{$status == 1 ? 'Eligible' : 'Not Eligible'}}</td>
                    </tr>
                    @endif
                @endforeach

                {{-- Fill with blank rows so the table always has at least 12 --}}
                @for($i = $rows; $i < 12; $i++)
                    <tr>
                        <td>&nbsp;</td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            </tbody>
        </table>

        <table class="issue-table">
            <tr>
                <td style="width: 66%;">
                    Date of Issue: <span class="dotted-line" style="width: 130px;"></span>
                </td>
                <td style="width: 34%;">
                    Assistant Registrar:
                    <img src="{{public_path('images/ar_signature.png')}}" style="height: 32px; vertical-align: middle; margin-left: 12px;">
                </td>
            </tr>
        </table>

        <div class="attestation-box no-break">
            <div class="attestation-title">ATTESTATION</div>
            <div class="attestation-line">The candidate shall sign below in the presence of his or her mentor.</div>
            <div class="attestation-line">
                Candidate&rsquo;s Full Name: <span class="dotted-line" style="width: 475px;"></span>
            </div>
            <div class="attestation-line">
                <table>
                    <tr>
                        <td style="width: 70%; padding: 0;">Candidate&rsquo;s Signature: <span class="dotted-line" style="width: 240px;"></span></td>
                        <td style="padding: 0;">Date: <span class="dotted-line" style="width: 150px;"></span></td>
                    </tr>
                </table>
            </div>
            <div class="attestation-line">
                I certify that the candidate whose signature appears above is personally known to me and has signed in my presence.
            </div>
            <div class="attestation-line">
                Mentor&rsquo;s Name: <span class="dotted-line" style="width: 390px;"></span>
            </div>
            <div class="attestation-line">
                Designation: <span class="dotted-line" style="width: 406px;"></span>
            </div>
            <div class="attestation-line" style="margin-bottom: 0;">
                Mentor&rsquo;s Signature: <span class="dotted-line" style="width: 150px;"></span>
                &nbsp;&nbsp;Date: <span class="dotted-line" style="width: 90px;"></span>
                &nbsp;Official Seal:
            </div>
        </div>

        {{-- Page 2: Examination Attendance Record --}}
        <div style="page-break-before: always;"></div>

        <div class="attendance-title">EXAMINATION ATTENDANCE RECORD</div>

        <table class="attendance-meta">
            <tr>
                <td>Index Number: {{$student['indexno']}}</td>
                <td style="text-align: right;">@if($type=='P')Year: {{$exam['year']}} @endif Semester: {{$exam['semester']}} Examination &ndash; {{$exam['period']}}</td>
            </tr>
        </table>

        <div class="attendance-note">
            Present this card to the Supervisor or Invigilator at each examination for verification and endorsement. Retain the card for subsequent examinations unless otherwise directed by the Supervisor.
        </div>

        <table class="bordered attendance-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No.</th>
                    <th style="width: 13%;">Date</th>
                    <th style="width: 12%;">Course<br/>Code</th>
                    <th style="width: 40%;">Course Title</th>
                    <th style="width: 15%;">Candidate&rsquo;s<br/>Signature</th>
                    <th style="width: 15%;">Invigilator&rsquo;s<br/>Signature</th>
                </tr>
            </thead>
            <tbody>
                @for($i = 1; $i < 30; $i++)
                    <tr>
                        <td>{{$i}}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endfor
            </tbody>
        </table>
    @endforeach
</body>
</html>
