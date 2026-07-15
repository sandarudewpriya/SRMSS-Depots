
<!DOCTYPE html>
<html>
<head>
    <title>Schedule Report</title>
    <style>
        table{
            width:100%;
            border-collapse:collapse;
        }
        th,td{
            border:1px solid #000;
            padding:5px;
        }
    </style>
</head>
<body>

<h2>Schedule Report</h2>

<table>
    <thead>
    <tr>
        <th>ID#</th>
        <th>Depot</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Route Number</th>
        <th>Route</th>
        <th>Bus Number</th>
        <th>Driver</th>
        <th>Helper</th>
        <th>Assign User</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $row)
        <tr>
            <td>{{ $row->id }}</td>
            <td>{{ $row->allocation->depot->Name }}</td>
            <td>{{ $row->Date }}</td>
            <td>{{ $row->Time }}</td>
            <td>{{ $row->Status }}</td>
            <td>{{ $row->allocation->route->Route_Number }}</td>
            <td>{{ $row->allocation->route->Name }}</td>
            <td>{{ $row->allocation->vehical->Bus_Number }}</td>
            <td>{{ $row->allocation->driver->Name }}</td>
            <td>{{ $row->allocation->helper->Name }}</td>
            <td>{{ $row->allocation->user->Name }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>
