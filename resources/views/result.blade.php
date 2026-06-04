<!DOCTYPE html>
<html>
<head>
    <title>Validation Result</title>
</head>
<body>
    <h2>Input Accepted Successfully</h2>

    <h3>Filtered Field Data</h3>
    <p><strong>Username:</strong> {{ $filteredData['username'] }}</p>
    <p><strong>Email:</strong> {{ $filteredData['email'] }}</p>

    <h3>How SQL Injection Is Prevented Here</h3>
    <p>
        In this form flow, user input is first filtered and then validated with strict rules.
        That removes suspicious characters and rejects invalid formats before data is used.
    </p>
    <p>
        In Laravel, SQL injection is prevented when using Eloquent or Query Builder because
        values are sent as bound parameters instead of being concatenated into raw SQL strings.
        As long as raw queries are avoided (or parameter binding is used), injected SQL code is not executed.
    </p>

    <p><a href="/">Go Back</a></p>
</body>
</html>
