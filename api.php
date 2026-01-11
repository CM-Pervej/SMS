<?php
header('Content-Type: application/json');

// Read JSON
$json = file_get_contents("students.json");
$data = json_decode($json, true);

// Get action
$action = $_POST['action'] ?? '';

// Helper to check uniqueness
function existsUnique($data, $field, $value, $skipId = null) {
    foreach($data as $s) {
        if($s[$field] === $value) {
            if($skipId !== null && $s['id'] === $skipId) continue;
            return true;
        }
    }
    return false;
}

// Add new student
if($action === "add") {
    $name = $_POST["name"] ?? '';
    $id = $_POST["id"] ?? '';
    $email = $_POST["email"] ?? '';
    $contact = $_POST["contact"] ?? '';

    if(empty($name) || empty($id)) {
        echo json_encode(["status"=>"error","msg"=>"Name and ID are required"]);
        exit;
    }

    if(existsUnique($data, "id", $id)) {
        echo json_encode(["status"=>"error","msg"=>"Student ID already exists"]);
        exit;
    }
    if($email && existsUnique($data, "email", $email)) {
        echo json_encode(["status"=>"error","msg"=>"Email already exists"]);
        exit;
    }
    if($contact && existsUnique($data, "contact", $contact)) {
        echo json_encode(["status"=>"error","msg"=>"Contact already exists"]);
        exit;
    }

    $newStudent = [
        "name"=>$name,
        "id"=>$id,
        "birth"=>$_POST["birth"] ?? '',
        "gender"=>$_POST["gender"] ?? '',
        "email"=>$email,
        "contact"=>$contact
    ];

    $data[] = $newStudent;
    file_put_contents("students.json", json_encode($data, JSON_PRETTY_PRINT));
    echo json_encode(["status"=>"success","msg"=>"Student added successfully"]);
    exit;
}

// Update existing student
if($action === "update") {
    $id = $_POST["id"] ?? '';
    foreach($data as &$student) {
        if($student["id"] === $id) {

            $email = $_POST["email"] ?? '';
            $contact = $_POST["contact"] ?? '';

            if($email && existsUnique($data,"email",$email,$id)) {
                echo json_encode(["status"=>"error","msg"=>"Email already exists"]);
                exit;
            }
            if($contact && existsUnique($data,"contact",$contact,$id)) {
                echo json_encode(["status"=>"error","msg"=>"Contact already exists"]);
                exit;
            }

            $student["name"] = $_POST["name"];
            $student["birth"] = $_POST["birth"] ?? '';
            $student["gender"] = $_POST["gender"] ?? '';
            $student["email"] = $email;
            $student["contact"] = $contact;

            file_put_contents("students.json", json_encode($data, JSON_PRETTY_PRINT));
            echo json_encode(["status"=>"success","msg"=>"Student updated successfully"]);
            exit;
        }
    }
    echo json_encode(["status"=>"error","msg"=>"Student not found"]);
    exit;
}

// Delete student
if($action === "delete") {
    $id = $_POST["id"] ?? '';
    $found = false;
    foreach($data as $key => $student) {
        if($student["id"] === $id) {
            unset($data[$key]);
            $data = array_values($data);
            file_put_contents("students.json", json_encode($data, JSON_PRETTY_PRINT));
            $found = true;
            break;
        }
    }
    echo json_encode($found ? ["status"=>"success","msg"=>"Student deleted successfully"] : ["status"=>"error","msg"=>"Student not found"]);
    exit;
}

// Default: return all students
echo json_encode($data);
?>
