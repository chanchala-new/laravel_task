<!DOCTYPE html>
<html>
<head>
    <title>Seller List</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
    </style>
   

</head>
<body>

<h2>Seller Listing</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Country</th>
            <th>State</th>
            <th>Skills</th>
        </tr>
    </thead>
    <tbody>
        @forelse($sellers as $seller)
        <tr>
            <td>{{ $seller->id }}</td>
            <td>{{ $seller->name }}</td>
            <td>{{ $seller->email }}</td>
            <td>{{ $seller->mobile_no }}</td>
            <td>{{ $seller->country }}</td>
            <td>{{ $seller->state }}</td>
            <td>
                @foreach($seller->skills as $skill)
                    <span>{{ $skill }}</span>
                @endforeach
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7">No sellers found</td>
        </tr>
        @endforelse
    </tbody>
</table>

<br>

<!-- Pagination Links -->
{{ $sellers->links() }}

</body>
</html>
