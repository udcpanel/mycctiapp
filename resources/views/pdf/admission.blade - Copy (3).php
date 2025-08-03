<head>
  <meta charset="UTF-8">
  <title>Application #{{ $application->application_number }}</title>
  <style>
      @page { margin: 40px; }
      body {
          font-family: 'DejaVu Sans', sans-serif;
          font-size: 11px;
          line-height: 1.6;
          color: #3d0c0c; /* Dark red-brown for main text */
          margin: 0;
          padding: 0;
          background-color: #fffafa;
      }
      h1 {
          text-align: center;
          color: #E73327; /* Deep red for main heading */
          margin-bottom: 25px;
          font-size: 28px;
          font-weight: 700;
          border-bottom: 3px solid #ffebeb;
          padding-bottom: 15px;
          letter-spacing: 0.5px;
      }
      p {
          margin-bottom: 8px;
      }
      strong {
          font-weight: 600;
      }
      table {
          width: 100%;
          border-collapse: collapse;
          margin-bottom: 25px;
          background-color: #ffffff;
          box-shadow: 0 4px 12px rgba(0,0,0,0.08);
          border-radius: 10px;
          overflow: hidden;
      }
      th, td {
          padding: 12px 18px;
          text-align: left;
          border-bottom: 1px solid #fcecec;
      }
      th {
          background-color: #ffebeb; /* Light red for headers */
          color: #a0522d;
          font-weight: 700;
          text-transform: uppercase;
          font-size: 10px;
          letter-spacing: 0.5px;
      }
      tr:nth-child(even) {
          background-color: #fffdfd; /* Subtle zebra striping */
      }
      tr:last-child td {
          border-bottom: none;
      }
      .section-header {
          background-color: #E73327; /* Sienna for section headers */
          color: #ffffff;
          font-weight: 700;
          padding: 12px 18px;
          margin-top: 30px;
          margin-bottom: 15px;
          border-radius: 8px;
          font-size: 14px;
          text-transform: uppercase;
          letter-spacing: 0.8px;
      }
      .photo-container {
          text-align: center;
          margin-bottom: 30px;
      }
      .photo {
          width: 120px;
          height: 120px;
          border-radius: 50%;
          object-fit: cover;
          border: 4px solid #ffadb5; /* Bootstrap red for border */
          box-shadow: 0 0 15px rgba(220, 53, 69, 0.4);
      }
      .footer {
          text-align: center;
          margin-top: 40px;
          font-size: 10px;
          color: #7f8c8d;
          border-top: 1px solid #e0e6ed;
          padding-top: 15px;
      }
      .signature-container {
          display: flex;
          justify-content: space-between;
          margin-top: 100px;
          margin-bottom: 20px;
          width: 100%;

      }
      .signature-box {
          text-align: center;
          width: 45%; /* Adjust as needed */
          padding-top: 10px;
          display: inline-block;
          
      }
      .signature-line {
          border-bottom: 1px solid #000;
          width: 80%; /* Adjust line length */
          margin: 0 auto 5px auto; /* Center the line and add space below */
      }
  </style>
</head>
<body>
  <h2 style="text-align: center; margin:0">Chittagong Computer Technology Institute</h2>
  <h1>Admission Application</h1>

  <div class="photo-container">
      <img src="{{ $application->photo_base64 }}" alt="Applicant Photo" class="photo">
  </div>

  <p style="text-align:center; margin-bottom: 25px; font-size: 14px; color: #555;">
      <strong>Admission Roll:</strong> <span style="color: #dc3545; font-weight: 700;">{{ $application->application_number }}</span>
  </p>

  <table>
    <thead>
        <tr><th colspan="4" class="section-header">Personal Information</th></tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Name</strong></td>
            <td>{{ $application->name }}</td>
            <td><strong>Father's Name</strong></td>
            <td>{{ $application->father_name }}</td>
        </tr>
        <tr>
            <td><strong>Mother's Name</strong></td>
            <td>{{ $application->mother_name }}</td>
            <td><strong>Date of Birth</strong></td>
            <td>{{ $application->date_of_birth }}</td>
        </tr>
        <tr>
            <td><strong>Age</strong></td>
            <td>{{ $application->age }}</td>
            <td><strong>Gender</strong></td>
            <td>{{ ucfirst($application->gender) }}</td>
        </tr>
        <tr>
            <td><strong>Nationality</strong></td>
            <td>{{ $application->nationality }}</td>
            <td><strong>Religion</strong></td>
            <td>{{ $application->religion }}</td>
        </tr>
        <tr>
            <td><strong>NID/Birth/Passport</strong></td>
            <td>{{ $application->nid_or_birth_or_passport }} ({{ $application->nid_type }})</td>
            <td><strong>Educational Qualification</strong></td>
            <td>{{ $application->educational_qualification }}</td>
        </tr>
        <tr>
            <td><strong>Occupation</strong></td>
            <td>{{ $application->occupation }}</td>
            <td></td>
            <td></td>
        </tr>
    </tbody>
  </table>

  <table>
    <thead>
        <tr><th colspan="2" class="section-header">Contact Information</th></tr>
    </thead>
    <tbody>
        <tr><td>Contact Number</td><td>{{ $application->contact_number }}</td></tr>
        <tr><td>Email</td><td>{{ $application->email }}</td></tr>
        <tr><td>Present Address</td><td>{{ $application->present_address }}</td></tr>
        <tr><td>Permanent Address</td><td>{{ $application->permanent_address }}</td></tr>
    </tbody>
  </table>

  <table>
    <thead>
        <tr><th colspan="2" class="section-header">Course & Batch Details</th></tr>
    </thead>
    <tbody>
        <tr><td>Course</td><td>{{ $application->course->title }} ({{ $application->course_id }})</td></tr>
        <tr><td>Batch</td><td>{{ $application->batch }}</td></tr>
        <tr><td>Preferred Time</td><td>{{ $application->preferred_batch_time }}</td></tr>
        <tr><td>Course Fee</td><td>{{ $application->course_fee }}</td></tr>
    </tbody>
  </table>

  <table>
    <thead>
        <tr><th colspan="2" class="section-header">Application Status</th></tr>
    </thead>
    <tbody>
        <tr><td>Status</td><td>{{ ucfirst(str_replace('_', ' ', $application->status)) }}</td></tr>
        @if($application->approvedBy)
        <tr><td>Approved By</td><td>{{ $application->approvedBy->name }}</td></tr>
        <tr><td>Approved At</td><td>{{ \Carbon\Carbon::parse($application->approved_at)->format('d M Y, h:i A') }}</td></tr>
        @endif
        @if($application->rejection_reason)
        <tr><td>Rejection Reason</td><td>{{ $application->rejection_reason }}</td></tr>
        @endif
        @if($application->referredByUser)
        <tr><td>Referred By</td><td>{{ $application->referredByUser->name }} ({{ $application->referredByUser->student_id }})</td></tr>
        @endif
    </tbody>
  </table>

  @if($application->payments->count() > 0)
  <table>
    <thead>
        <tr><th colspan="6" class="section-header">Payment Information</th></tr>
        <tr>
            <th>Status</th>
            <th>Amount</th>
            <th>Transaction ID</th>
            <th>Method</th>
            <th>Mobile</th>
            <th>Paid At</th>
        </tr>
    </thead>
    <tbody>
        @foreach($application->payments as $payment)
        <tr>
            <td>{{ ucfirst($payment->status) }}</td>
            <td>{{ $payment->amount }}</td>
            <td>{{ $payment->transaction_id }}</td>
            <td>{{ $payment->method }}</td>
            <td>{{ $payment->mobile }}</td>
            <td>{{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, h:i A') }}</td>
        </tr>
        @endforeach
    </tbody>
  </table>
  @else
  <p style="text-align: center; color: #7f8c8d; margin-top: 25px;">No payment information available.</p>
  @endif

  <div class="footer">
    <div class="signature-container">
      <div class="signature-box">
        <div class="signature-line"></div>
        <p>Student Signature</p>
      </div>
      <div class="signature-box">
        <div class="signature-line"></div>
        <p>Authorized Signature</p>
      </div>
    </div>
    <p>Generated on {{ \Carbon\Carbon::now()->format('d M Y, h:i A') }}</p>
  </div>
</body>
</html>
