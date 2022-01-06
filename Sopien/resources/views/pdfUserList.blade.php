<!DOCTYPE html>
<html>
<head>
<style>
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #FFA500;
  color: white;
}
</style>
</head>
<body>

<h1>User List</h1>

<table id="customers">
  <tr>
    <th>First Name</th>
    <th>Middle Name</th>
    <th>Last Name</th>
    <th>Account Status</th>
  </tr>
  @foreach($users as $user)
  <tr>

        <td>
            {{$user->name}}
        </td>
        <td>
            {{$user->middlename}}
        </td>
        <td>
            {{$user->lastname}}
        </td>
        <td>
           {{$user->Account_Status}}
        </td>
</tr>
@endforeach
</table>

</body>
</html>


