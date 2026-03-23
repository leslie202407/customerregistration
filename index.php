<!DOCTYPE html>
<html>
<head>
<title>Customer System</title>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="customer.js"></script>

</head>

<body>

<h2>Customer Registration</h2>

<form id="customerForm">

Customer ID:
<input type="text" id="Customer_ID"><br><br>

Name:
<input type="text" id="Name"><br><br>

Contact No:
<input type="text" id="Contact_No."><br><br>

Address:
<input type="text" id="Address"><br><br>

Customer Type:
<input type="text" id="Customer_type"><br><br>

<button type="submit">Submit</button>

</form>

<br>

<div id="result"></div>

<hr>

<h2>Customer List</h2>

<table border="1">
<button type="edit">Edit</button>
<button type="delete">Delete</button>
<thead>
<tr>
<th>Customer ID</th>
<th>Name</th>
<th>Contact No.</th>
<th>Address</th>
<th>Customer Type</th>
</tr>
</thead>

<tbody id="customerTable"></tbody>

</table>

</body>
</html>