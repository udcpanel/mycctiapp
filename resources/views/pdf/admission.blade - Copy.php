<head>
  <meta charset="UTF-8">
  <title>Application #{{ $application->application_number }}</title>
  <style>
      @page { margin: 40px; }
      body {
          font-family: 'DejaVu Sans', sans-serif;
          font-size: 11px;
          line-height: 1.6;
          color: #34495e; /* Dark charcoal for main text */
          margin: 0;
          padding: 0;
          background-color: #f9fbfd;
      }
      h1 {
          text-align: center;
          color: #2c3e50; /* Deep blue-gray for main heading */
          margin-bottom: 25px;
          font-size: 28px;
          font-weight: 700;
          border-bottom: 3px solid #e0e6ed;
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
          border-bottom: 1px solid #f0f4f7;
      }
      th {
          background-color: #eef2f7; /* Light blue-gray for headers */
          color: #4a657c;
          font-weight: 700;
          text-transform: uppercase;
          font-size: 10px;
          letter-spacing: 0.5px;
      }
      tr:nth-child(even) {
          background-color: #fdfdfe; /* Subtle zebra striping */
      }
      tr:last-child td {
          border-bottom: none;
      }
      .section-header {
          background-color: #4a657c; /* Dark blue-gray for section headers */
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
          border: 4px solid #3498db; /* Vibrant blue border */
          box-shadow: 0 0 15px rgba(52, 152, 219, 0.4);
      }
      .footer {
          text-align: center;
          margin-top: 40px;
          font-size: 10px;
          color: #7f8c8d;
          border-top: 1px solid #e0e6ed;
          padding-top: 15px;
      }
  </style>
</head>
<body>
  <h1>Admission Application</h1>

  <div class="photo-container">
      <img src="{{ $application->photo_url }}" alt="Applicant Photo" class="photo">
  </div>

  <p style="text-align:center; margin-bottom: 25px; font-size: 14px; color: #555;">
      <strong>Application Roll:</strong> <span style="color: #3498db; font-weight: 700;">{{ $application->application_number }}</span>
  </p>

  <table>
    <thead>
        <tr><th colspan="2" class="section-header">Personal Information</th></tr>
    </thead>
    <tbody>
        <tr><td>Name</td><td>{{ $application->name }}</td></tr>
        <tr><td>Father's Name</td><td>{{ $application->father_name }}</td></tr>
        <tr><td>Mother's Name</td><td>{{ $application->mother_name }}</td></tr>
        <tr><td>Date of Birth</td><td>{{ $application->date_of_birth }}</td></tr>
        <tr><td>Age</td><td>{{ $application->age }}</td></tr>
        <tr><td>Gender</td><td>{{ ucfirst($application->gender) }}</td></tr>
        <tr><td>Nationality</td><td>{{ $application->nationality }}</td></tr>
        <tr><td>Religion</td><td>{{ $application->religion }}</td></tr>
        <tr><td>NID/Birth/Passport</td><td>{{ $application->nid_or_birth_or_passport }} ({{ $application->nid_type }})</td></tr>
        <tr><td>Educational Qualification</td><td>{{ $application->educational_qualification }}</td></tr>
        <tr><td>Occupation</td><td>{{ $application->occupation }}</td></tr>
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
    Generated on {{ \Carbon\Carbon::now()->format('d M Y, h:i A') }}
  </div>
</body>
</html>
