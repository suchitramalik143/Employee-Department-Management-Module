<h1>New Appointment Notification</h1>
<p>A new appointment has been created with the following details:</p>

<ul>
    <li><strong>First Name:</strong> {{ $appointment['first_name'] }}</li>
    <li><strong>Last Name:</strong> {{ $appointment['last_name'] }}</li>
    <li><strong>Gender:</strong> {{ ucfirst($appointment['gender']) }}</li>
    <li><strong>Email:</strong> {{ $appointment['email'] }}</li>
    <li><strong>Contact Method:</strong> {{ ucfirst($appointment['contact_method']) }}</li>
    <li><strong>Mobile Number:</strong> {{ $appointment['mobile_number'] }}</li>
    <li><strong>Preferred Contact Time:</strong> {{ $appointment['prefferd_contact_time'] }}</li>
    @if ($appointment['address'])
        <li><strong>Address:</strong> {{ $appointment['address'] }}</li>
    @endif
</ul>
