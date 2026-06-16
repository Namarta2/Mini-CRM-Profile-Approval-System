<?php
include 'backend.php';

$result = mysqli_query($conn,
"SELECT profiles.id,
        profiles.full_name,
        profiles.phone,
        profiles.bio,
        profiles.status,
        users.name
 FROM profiles
 JOIN users ON users.id = profiles.user_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <style>
        body{
            font-family: Arial;
            background:#f4f6f8;
            padding:20px;
        }

        table{
            width:100%;
            border-collapse: collapse;
            background:white;
            box-shadow:0px 0px 10px #ccc;
        }

        th,td{
            padding:12px;
            border:1px solid #ddd;
            text-align:center;
        }

        th{
            background:#3B82F6;
            color:white;
        }


        a{
            text-decoration:none;
            padding:6px 12px;
            border-radius:5px;
            color:white;
        }

        .approve{
            background:#DCFCE7;
            color:#166534;
        }

        .reject{
            background:#FEE2E2;
            color:#991B1B;
        }

        .container{
            max-width:1000px;
            margin:auto;
        }

        h1{
            text-align:center;
            margin-bottom:20px;
        }
    </style>
</head>

<body>

<div class="container">

<h1>Admin Panel - Pending Profiles</h1>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Bio</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['bio']; ?></td>
    <td><?php echo $row['status']; ?></td>

    <td>
        <a class="approve"
           href="approve.php?id=<?php echo $row['id']; ?>">
           Approve
        </a>

        <a class="reject"
           href="reject.php?id=<?php echo $row['id']; ?>">
           Reject
        </a>
    </td>
</tr>

<?php
    }
}
else
{
    echo "<tr><td colspan='6'>No pending profiles</td></tr>";
}
?>

</table>

</div>

</body>
</html>