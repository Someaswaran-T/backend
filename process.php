<?php
$servername = "localhost";
$username = "root"; // your MySQL username
$password = ""; // your MySQL password
$dbname = "anna_university"; // your MySQL database name
$port = 3306;

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input data
function sanitize_input($data, $conn) {
    return htmlspecialchars(mysqli_real_escape_string($conn, $data));
}

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'insert') {
        $student_name = sanitize_input($_POST['student_name'], $conn);
        $tenth_mark = sanitize_input($_POST['10th_mark'], $conn);
        $twelfth_mark = sanitize_input($_POST['12th_mark'], $conn);
        $gender = sanitize_input($_POST['gender'], $conn);
        $age = sanitize_input($_POST['age'], $conn);
        $cut_off = sanitize_input($_POST['cut_off'], $conn);
        $department = sanitize_input($_POST['department'], $conn);
        $language = isset($_POST['language']) ? sanitize_input(implode(",", $_POST['language']), $conn) : '';
        $ph_number = sanitize_input($_POST['ph_number'], $conn);

        $sql = "INSERT INTO counselling (student_name, tenth_mark, twelfth_mark, gender, age, cut_off, department, language, ph_number) 
                VALUES ('$student_name', '$tenth_mark', '$twelfth_mark', '$gender', '$age', '$cut_off', '$department', '$language', '$ph_number')";

        if ($conn->query($sql) === TRUE) {
            echo "Insert successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    if ($action == 'delete') {
        $id = sanitize_input($_POST['id'], $conn);

        if ($id) {
            $sql = "DELETE FROM counselling WHERE id='$id'";

            if ($conn->query($sql) === TRUE) {
                echo "Record deleted successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "ID is required to delete a record";
        }
    }

    if ($action == 'update') {
        $id = sanitize_input($_POST['id'], $conn);

        if ($id) {
            $student_name = sanitize_input($_POST['student_name'], $conn);
            $tenth_mark = sanitize_input($_POST['10th_mark'], $conn);
            $twelfth_mark = sanitize_input($_POST['12th_mark'], $conn);
            $gender = sanitize_input($_POST['gender'], $conn);
            $age = sanitize_input($_POST['age'], $conn);
            $cut_off = sanitize_input($_POST['cut_off'], $conn);
            $department = sanitize_input($_POST['department'], $conn);
            $language = isset($_POST['language']) ? sanitize_input(implode(",", $_POST['language']), $conn) : '';
            $ph_number = sanitize_input($_POST['ph_number'], $conn);

            $sql = "UPDATE counselling 
                    SET student_name='$student_name', tenth_mark='$tenth_mark', twelfth_mark='$twelfth_mark', gender='$gender', age='$age', cut_off='$cut_off', department='$department', language='$language', ph_number='$ph_number'
                    WHERE id='$id'";

            if ($conn->query($sql) === TRUE) {
                echo "Record updated successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "ID is required to update a record";
        }
    }

    if ($action == 'show_db') {
        $sql = "SELECT * FROM counselling";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table border='1'>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>10th Mark</th>
                        <th>12th Mark</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Cut Off</th>
                        <th>Department</th>
                        <th>Language</th>
                        <th>Phone Number</th>
                    </tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['student_name']}</td>
                        <td>{$row['tenth_mark']}</td>
                        <td>{$row['twelfth_mark']}</td>
                        <td>{$row['gender']}</td>
                        <td>{$row['age']}</td>
                        <td>{$row['cut_off']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['language']}</td>
                        <td>{$row['ph_number']}</td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "0 results";
        }
    }

    if ($action == 'select') {
        $student_name = sanitize_input($_POST['student_name'], $conn);
        $sql = "SELECT * FROM counselling WHERE student_name='$student_name'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<table border='1'>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>10th Mark</th>
                        <th>12th Mark</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Cut Off</th>
                        <th>Department</th>
                        <th>Language</th>
                        <th>Phone Number</th>
                    </tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['student_name']}</td>
                        <td>{$row['tenth_mark']}</td>
                        <td>{$row['twelfth_mark']}</td>
                        <td>{$row['gender']}</td>
                        <td>{$row['age']}</td>
                        <td>{$row['cut_off']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['language']}</td>
                        <td>{$row['ph_number']}</td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "No results found for student name: $student_name";
        }
    }
}

$conn->close();
?>