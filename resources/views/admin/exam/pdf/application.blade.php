<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 22px 30px;
        }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #111;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .tar { text-align: right; }
        .tac { text-align: center; }
        .no-break { page-break-inside: avoid; }
        .header-table td {
            padding: 0;
            vertical-align: middle;
        }
        .uni-title {
            font-size: 13.5px;
            line-height: 1.45;
        }
        .doc-title {
            text-align: center;
            font-size: 12.5px;
            font-weight: bold;
            margin: 8px 0 6px 0;
        }
        .candidate-table td {
            padding: 2px 0 4px 0;
            font-size: 11px;
        }
        .blue-divider {
            border-bottom: 2px solid #2b6cb0;
            margin-bottom: 10px;
        }
        .section-heading {
            font-size: 11px;
            font-weight: bold;
            margin: 0 0 4px 0;
        }
        .instructions-list {
            margin: 0 0 10px 18px;
            padding: 0;
            line-height: 1.4;
        }
        .instructions-list li {
            margin-bottom: 2px;
        }
        .bordered, .bordered th, .bordered td {
            border: 1px solid #222;
        }
        .courses-table th, .courses-table td {
            padding: 4px 6px;
            font-size: 10.5px;
            text-align: left;
        }
        .courses-table th {
            font-weight: bold;
        }
        .issue-table {
            margin: 12px 0 10px 0;
        }
        .issue-table td {
            padding: 2px 0;
            vertical-align: bottom;
        }
        .dotted-line {
            display: inline-block;
            border-bottom: 1px dotted #333;
            height: 11px;
            vertical-align: bottom;
        }
        .attestation-box {
            border: 1.5px solid #4a86c8;
            border-radius: 16px;
            padding: 10px 16px;
            margin-top: 6px;
        }
        .attestation-title {
            text-align: center;
            font-weight: bold;
            font-size: 11.5px;
            margin: 0 0 6px 0;
        }
        .attestation-line {
            margin-bottom: 8px;
            line-height: 1.4;
        }
        .attendance-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            margin: 0 0 8px 0;
        }
        .attendance-meta td {
            padding: 2px 0 6px 0;
            font-size: 11px;
        }
        .attendance-note {
            margin: 0 0 8px 0;
            line-height: 1.35;
            font-size: 10.5px;
        }
        .attendance-table th {
            padding: 4px 4px;
            font-size: 10px;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
        }
        .attendance-table td {
            padding: 3px 4px;
            font-size: 10px;
            height: 17px;
        }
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
                <td style="width: 78px;">
                    <img src="{{public_path('images/logo.png')}}" style="height: 64px;">
                </td>
                <td class="uni-title" style="padding-left: 8px;">
                    RAJARATA UNIVERSITY OF SRI LANKA<br/>
                    FACULTY OF AGRICULTURE<br/>
                    Bachelor of Science Honours in Agriculture Degree Programme<br/>
                    @if($type=='P')Year {{$exam['year']}} @endif Semester {{$exam['semester']}} Examination &ndash; {{$exam['period']}}
                </td>
            </tr>
        </table>

        <div class="doc-title">EXAMINATION ADMISSION CARD</div>

        <table class="candidate-table">
            <tr>
                <td>Name of Candidate: {{$student['full_name']}}</td>
                <td class="tar">Index Number: {{$student['indexno']}}</td>
            </tr>
        </table>
        <div class="blue-divider"></div>

        <div class="section-heading">INSTRUCTIONS TO CANDIDATES</div>
        <ol class="instructions-list">
            <li>Report outside the examination hall at least 15 minutes before the commencement of each examination.</li>
            <li>Present this admission card together with the Student Record Book or Student Identity Card to gain admission to the examination hall.</li>
            <li>Do not bring unauthorized materials or electronic devices into the examination hall.</li>
            <li>All signatures shall be made in blue or black ink.</li>
            <li>Comply with the instructions of the Supervisor and Invigilators. Failure to comply may result in action in accordance with University examination regulations.</li>
        </ol>

        <div class="section-heading">COURSES REGISTERED FOR EXAMINATION</div>
        <table class="bordered courses-table">
            <thead>
                <tr>
                    <th style="width: 16%;">Course Code</th>
                    <th style="width: 66%;">Course Title</th>
                    <th style="width: 18%;">Eligibility</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($student['subjects'] as $key => $status)
                    @if(isset($subjects[$key]))
                    <tr>
                        <td>{{$subjects[$key]['code']}}</td>
                        <td>{{$subjects[$key]['name']}}</td>
                        <td>{{$status == 1 ? 'Eligible' : 'Not Eligible'}}</td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <table class="issue-table">
            <tr>
                <td style="width: 55%;">
                    Date of Issue: <span class="dotted-line" style="width: 140px;"></span>
                </td>
                <td class="tar" style="width: 45%;">
                    Assistant Registrar:
                    <img src="{{public_path('images/ar_signature.png')}}" style="height: 28px; vertical-align: middle; margin-left: 6px;">
                </td>
            </tr>
        </table>

        <div class="attestation-box no-break">
            <div class="attestation-title">ATTESTATION</div>
            <div class="attestation-line">The candidate shall sign below in the presence of his or her mentor.</div>
            <div class="attestation-line">
                Candidate&rsquo;s Full Name: <span class="dotted-line" style="width: 495px;"></span>
            </div>
            <div class="attestation-line">
                Candidate&rsquo;s Signature: <span class="dotted-line" style="width: 210px;"></span>
                &nbsp;&nbsp;&nbsp;Date: <span class="dotted-line" style="width: 195px;"></span>
            </div>
            <div class="attestation-line">
                I certify that the candidate whose signature appears above is personally known to me and has signed in my presence.
            </div>
            <div class="attestation-line">
                Mentor&rsquo;s Name: <span class="dotted-line" style="width: 340px;"></span>
            </div>
            <div class="attestation-line">
                Designation: <span class="dotted-line" style="width: 355px;"></span>
            </div>
            <div class="attestation-line" style="margin-bottom: 2px;">
                Mentor&rsquo;s Signature: <span class="dotted-line" style="width: 140px;"></span>
                &nbsp;&nbsp;Date: <span class="dotted-line" style="width: 105px;"></span>
                &nbsp;&nbsp;Official Seal:
            </div>
        </div>

        {{-- Page 2: Examination Attendance Record --}}
        <div style="page-break-before: always;"></div>

        <div class="attendance-title">EXAMINATION ATTENDANCE RECORD</div>

        <table class="attendance-meta">
            <tr>
                <td>Index Number: {{$student['indexno']}}</td>
                <td class="tar">@if($type=='P')Year: {{$exam['year']}} @endif Semester: {{$exam['semester']}} Examination &ndash; {{$exam['period']}}</td>
            </tr>
        </table>

        <div class="attendance-note">
            Present this card to the Supervisor or Invigilator at each examination for verification and endorsement. Retain the card for subsequent examinations unless otherwise directed by the Supervisor.
        </div>

        <table class="bordered attendance-table">
            <thead>
                <tr>
                    <th style="width: 6%;">No.</th>
                    <th style="width: 12%;">Date</th>
                    <th style="width: 12%;">Course<br/>Code</th>
                    <th style="width: 40%;">Course Title</th>
                    <th style="width: 15%;">Candidate&rsquo;s<br/>Signature</th>
                    <th style="width: 15%;">Invigilator&rsquo;s<br/>Signature</th>
                </tr>
            </thead>
            <tbody>
                @for($i = 1; $i < 30; $i++)
                    <tr>
                        <td class="tac">{{$i}}</td>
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
