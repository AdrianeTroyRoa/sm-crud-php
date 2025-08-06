<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
<div class="m-5">

<?php
echo "<h1>Student Management</h1>";
$create_button =
    "<button class='btn btn-primary' data-bs-toggle='modal' data-bs-target='#createModal'>Create Student</button>";

echo $create_button;
?>

<!--Table of Records-->
<div>
<table class="table">
  <thead class="thead-dark">
    <tr>
<?php
$col_heads = ["ID", "Name", "Email", "Course", "Action"];

foreach ($col_heads as $i) {
    echo "<th scope='col'>$i</th>";
}
?>
    </tr>
  </thead>
  <tbody>
<?php
$servername = "";
$username = "";
$password = "";
$dbname = "";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM student";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
  // output data of each row
  while($curr_student = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<th scope='row'>" . $curr_student["id"] . "</th>";
    echo "<td>" .
        $curr_student["firstName"] .
        " " .
        $curr_student["lastName"] .
        "</td>";
    echo "<td>" . $curr_student["email"] . "</td>";
    echo "<td>" . $curr_student["course"] . "</td>";
    echo "<td class='d-flex flex-column w-25'>";
    echo "<button class='btn btn-warning my-3' onClick='setEditModal(" .
        '"' .
        $curr_student["firstName"] .
        '"' .
        "," .
        '"' .
        $curr_student["lastName"] .
        '"' .
        "," .
        '"' .
        $curr_student["email"] .
        '"' .
        "," .
        '"' .
        $curr_student["course"] .
        '"' .
        ")' data-bs-toggle='modal' data-bs-target='#editModal'>Edit</button>";
    echo "<button class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#deleteModal' onClick='setDeleteModal(" . '"' . $curr_student['email'] . '"' . ")'>Delete</button>";
    echo "</td>";
  }
} else {
  echo "0 results";
}
mysqli_close($conn);
?>
  </tbody>
</table>
</div>

<!--edit modal-->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
	<form action="edit.php" method="post">
	      <div class="modal-header">
		<h1 class="modal-title fs-5" id="editModalLabel">Edit Student Info</h1>
		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	      </div>
	      <div class="modal-body">
		  <div class="mb-3">
		    <input type="text" class="form-control" id="firstNameInput" placeholder="First Name" name="firstName"> 
		  </div>
		  <div class="mb-3">
		    <input type="text" class="form-control" id="lastNameInput" placeholder="Last Name" name="lastName"> 
		  </div>
		  <div class="mb-3">
		    <input type="email" pattern ="^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$" class="form-control" id="emailInput" placeholder="Email" name="email">
		  </div>
		  <div class="mb-3">
		    <input type="text" class="form-control" id="courseInput" placeholder="Course" name="course"> 
		  </div>
	      </div>
	      <div class="modal-footer">
		<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
		<button type="submit" class="btn btn-primary">Save changes</button>
	      </div>
	</form>
    </div>
  </div>
</div>

<!--create modal-->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
	<form action="create.php" method="post">
	      <div class="modal-header">
		<h1 class="modal-title fs-5" id="createModalLabel">Create Student Entry</h1>
		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
	      </div>
	      <div class="modal-body">
		  <div class="mb-3">
		    <input type="text" class="form-control" placeholder="First Name" name="firstName"> 
		  </div>
		  <div class="mb-3">
		    <input type="text" class="form-control" placeholder="Last Name" name="lastName"> 
		  </div>
		  <div class="mb-3">
		    <input type="email"  pattern= "^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$" class="form-control" placeholder="Email" name="email">
		  </div>
		  <div class="mb-3">
		    <input type="text" class="form-control" placeholder="Course" name="course"> 
		  </div>
	      </div>
	      <div class="modal-footer">
		<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
		<button type="submit" class="btn btn-primary">Save changes</button>
	      </div>
	</form>
    </div>
  </div>
</div>

<!--delete modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
	<h1>Delete this Student?</h1>
      <div class="modal-footer">
	<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
	<form action="delete.php" method="post">
		<input type="hidden" id="emailToDelete" name="email">	
		<button type="submit" class="btn btn-danger">Delete record</button>
	</form>
      </div>
    </div>
  </div>
</div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
<script>
let isClicked = false;
const hello = () => {
	const hed = document.getElementById('hed');
	hed.innerHTML = isClicked ? "Student Management" : "You just clicked 'Create Student'";
	isClicked = !isClicked;
	console.log("hello. create button been clicked");
}

const setEditModal = (firstName, lastName, email, course) => {
	const firstNameInput = document.getElementById('firstNameInput');
	const lastNameInput = document.getElementById('lastNameInput');
	const emailInput = document.getElementById('emailInput');
	const courseInput = document.getElementById('courseInput');

	firstNameInput.value = firstName;
	lastNameInput.value = lastName;
	emailInput.value = email;
	courseInput.value = course;
}

const setDeleteModal = (email) => {
	const emailToDelete = document.getElementById('emailToDelete');

	emailToDelete.value = email;
}

</script>
  </body>
</html>
