<?php 
class User {
	public $conn;
	public $table_name;
	public $profile;
	public $errors;

	public function __construct()
	 {
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'user';
	    $this->profile = 'images/profile.png';
	    $this->errors = array();
	 }
    public function createAccount($data) {
       if(!empty($data['type'])) {
       	 $query = "INSERT INTO $this->table_name(username, password, first_name, last_name, middle_name, type, email, address, contact_no) VALUES('".$data['username']."','".md5($data['password'])."','".$data['first_name']."','".$data['last_name']."','".$data['middle_name']."','".$data['type']."','".$data['email']."','".$data['address']."','".$data['contact_no']."')";
       } else {
       	 $query = "INSERT INTO $this->table_name(username, password, first_name, last_name, middle_name, type, email, address, contact_no) VALUES('".$data['username']."','".md5($data['password'])."','".$data['first_name']."','".$data['last_name']."','".$data['middle_name']."',6,'".$data['email']."','".$data['address']."','".$data['contact_no']."')";
       }
       $result = $this->conn->query($query);

       return $result;
    }

    public function login($data) {
       $query = "SELECT * FROM $this->table_name WHERE username = '".$data['username']."' AND password = '".md5($data['password'])."'";
       $result = $this->conn->query($query);
       if($result){
       	 $data = $result->fetch_assoc();
       	 $this->updateOnlineStatus($data['user_id'], 1);
       }
       return $result;
    }

    public function updateProfile($data, $user_id) {
     
    	$query = "UPDATE $this->table_name SET username = '".$data['username']."', first_name = '".$data['first_name']."', middle_name = '".$data['middle_name']."', last_name = '".$data['last_name']."', email = '".$data['email']."', address = '".$data['address']."', contact_no = '".$data['contact_no']."', profile = '".$this->profile."' WHERE user_id = $user_id";
        $result = $this->conn->query($query);
        if($result) {
        	return true;
        } else {
        	echo json_encode($this->errors);
        }
    } 

    public function updateProfileImage($user_id) {
    	if(!empty($_FILES['profile']['name'])) {
    		$upload = json_decode($this->uploadProfileImage());
            if($upload->success) {
            	return $this->profile = $upload->profile;
            } else {
            	$this->errors[] = $upload->errors;
            }
    	}
    }

    public function uploadProfileImage() {
    	$target_dir = "../uploads/images/";
		$target_file = $target_dir . basename($_FILES["profile"]["name"]);
		$uploadOk = 1;
		$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
		$error = array();
	    $upload = "";

		// Check if file already exists
		if (file_exists($target_file)) {
		  unlink($target_file);
		}

		// Check file size
		if ($_FILES["profile"]["size"] > 10000000) {
		  $error[] = "Sorry, your file is too large.";
		  $uploadOk = 0;
		}

		// Allow certain file formats
		if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
		&& $imageFileType != "gif" ) {
		  $error[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
		  $uploadOk = 0;
		}

		// Check if $uploadOk is set to 0 by an error
		if ($uploadOk == 0) {
		  $error[] = "Sorry, your file was not uploaded.";
		// if everything is ok, try to upload file
		} else {
		  if (move_uploaded_file($_FILES["profile"]["tmp_name"], $target_file)) {
            $upload = $target_file;
		  } else {
		    $error[] = "Sorry, there was an error uploading your file.";
		  }
		}

		if(!empty($upload)) {
			return json_encode(['success' => true, 'profile' => $upload]);
		} else {
			return json_encode(['success' => false, 'errors' => $error]);
		}
    }
    
    public function getProfileImage($user_id) {
     
    	$query = "SELECT * FROM $this->table_name WHERE user_id = $user_id";
        $result = $this->conn->query($query);
        
        foreach($result as $r) {
        	return $r['profile'];
        }
    } 

    public function getUserData($user_id) {
    	$query = "SELECT * FROM $this->table_name WHERE user_id = $user_id";
        $result = $this->conn->query($query);
        
        foreach($result as $r) {
        	return $r;
        }
    }

    public function getAllResidentUsers() {
    	$query = "SELECT * FROM $this->table_name WHERE type = 6";
        $result = $this->conn->query($query);
        
        return $result;
    }

    public function getUsers() {
    	$query = "SELECT * FROM $this->table_name ORDER BY type ASC";
        $result = $this->conn->query($query);
        
        return $result;
    }

    public function getUsersOrderDescending() {
    	$query = "SELECT * FROM $this->table_name ORDER BY date_created DESC";
        $result = $this->conn->query($query);
        
        return $result;
    }

    public function getAllUsers() {
    	$query = "SELECT * FROM $this->table_name";
        $result = $this->conn->query($query);
        
        return $result->num_rows;
    }

    public function updateOnlineStatus($user_id, $status) {
    	$query = "UPDATE $this->table_name SET online = $status WHERE user_id = $user_id";
        $result = $this->conn->query($query);
        
        return $result->num_rows;
    }

    public function delete($id) {
    	$query = "DELETE FROM $this->table_name WHERE user_id = $id";
        $result = $this->conn->query($query);
        
        return $result->num_rows;
    }

    public function getUserById($user_id) {
    	$query = "SELECT * FROM $this->table_name WHERE user_id = $user_id";
        $result = $this->conn->query($query);
        
        return $result->fetch_assoc();
    }

    public function updateUser($data) {
        if(!empty($data['password'])) {
        	$query = "UPDATE $this->table_name SET first_name = '".$data['first_name']."', last_name = '".$data['last_name']."', middle_name = '".$data['middle_name']."', email = '".$data['email']."', username = '".$data['username']."', password = '".md5($data['password'])."', address = '".$data['address']."', contact_no = '".$data['contact_no']."' WHERE user_id = '".$data['user_id']."'";
        } else {
        	$query = "UPDATE $this->table_name SET first_name = '".$data['first_name']."', last_name = '".$data['last_name']."', middle_name = '".$data['middle_name']."', email = '".$data['email']."', username = '".$data['username']."', address = '".$data['address']."', contact_no = '".$data['contact_no']."' WHERE user_id = '".$data['user_id']."'";
        }
        $result = $this->conn->query($query);
        
        return $result;
    }

    public function getAllOfficials() {
    	$query = "SELECT * FROM $this->table_name WHERE type = 2 OR type = 3";
        $result = $this->conn->query($query);
        
        return $result;
    }

}

class Complaint {
	public $conn;
	public $table_name;
	public $profile;
	public $errors;
	public $file;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'complaint';
	    $this->errors = array();
	}

	public function fileComplaint($data, $user_id) {
		$file = $this->uploadFile();
		$file = json_decode($file);

		if($file->success && $file->file) {
			$query = "INSERT INTO $this->table_name(user_id, complaint, purok_id, complaint_type_id, description, witness, file_upload) VALUES($user_id,'".$data['complaint']."','".$data['purok']."','".$data['complaint_type']."','".$data['description']."','".$data['witness']."' ,'".$file->file."')";
	        $result = $this->conn->query($query);

	        return $result;
		} else {
		    
		    if(isset($file->errors)) {
               return $file;
		    } else {
		    	$query = "INSERT INTO $this->table_name(user_id, complaint, purok_id, complaint_type_id, description, witness) VALUES($user_id,'".$data['complaint']."','".$data['purok']."','".$data['complaint_type']."','".$data['description']."','".$data['witness']."')";
		        $result = $this->conn->query($query);

		        return $result;
		    }
		}
	}

    public function getComplaints($user_id) {
    	$query = "SELECT $this->table_name.*, purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.user_id = $user_id";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getComplaintsByStatus($user_id, $status) {
    	$query = "SELECT $this->table_name.*, purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.user_id = $user_id AND $this->table_name.status = $status";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllComplaints() {
    	$query = "SELECT $this->table_name.*, $this->table_name.created_at as 'complaint_date', purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id ORDER BY $this->table_name.status";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllComplaintsByDate($data) {
    	if(isset($data['from']) && isset($data['to'])) {
			$query = "SELECT $this->table_name.*, $this->table_name.created_at as 'complaint_date', purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') BETWEEN '".$data['from']."' AND '".$data['to']."' ORDER BY $this->table_name.status";

		} else if(isset($data['from'])) {
		    $query = "SELECT $this->table_name.*, $this->table_name.created_at as 'complaint_date', purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') = '".$data['from']."' ORDER BY $this->table_name.status";

		} else if(isset($data['to'])) {
		    $query = "SELECT $this->table_name.*, $this->table_name.created_at as 'complaint_date', purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') = '".$data['to']."' ORDER BY $this->table_name.status";

		} else {
			$query = "SELECT $this->table_name.*, $this->table_name.created_at as 'complaint_date', purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id ORDER BY $this->table_name.status";
		}
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllPendingComplaints() {
    	$query = "SELECT $this->table_name.*, $this->table_name.created_at as 'complaint_date', purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.status = 0";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllCancelledComplaints() {
    	$query = "SELECT $this->table_name.*, $this->table_name.created_at as 'complaint_date', $this->table_name.created_at as 'complaint_date', purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.status = 2";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllAcceptedComplaints() {
    	$query = "SELECT $this->table_name.*, $this->table_name.created_at as 'complaint_date', purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.status = 1";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllUserComplaints($user_id) {
    	$query = "SELECT $this->table_name.*, purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.user_id = $user_id";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllUserApprovedComplaints($user_id) {
        $query = "SELECT $this->table_name.*, purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.user_id = $user_id AND $this->table_name.status = 1";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllUserPendingComplaints($user_id) {
        $query = "SELECT $this->table_name.*, purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.user_id = $user_id AND $this->table_name.status = 0";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllUserCancelledComplaints($user_id) {
        $query = "SELECT $this->table_name.*, purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.user_id = $user_id AND $this->table_name.status = 2";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllComplaintsByStatus($status) {
    	$query = "SELECT $this->table_name.*, purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND status = $status";
        $result = $this->conn->query($query);

        return $result;
    }

    public function delete($id) {
    	$query = "DELETE FROM $this->table_name WHERE complaint_id = $id";
    	$result = $this->conn->query($query);

    	return $result;
    }

    public function updateStatus($data) {
    	$status = $data['status'];
    	$id = $data['id'];
    	$result = $this->conn->query("UPDATE complaint SET status = '$status', remarks = '".$data['remarks']."', updated_at = '".date('Y-m-d h:i:s')."' WHERE complaint_id = $id");

    	return $result;
    }

    public function getComplaintById($id) {
    	$result = $this->conn->query("SELECT * FROM complaint WHERE complaint_id = $id");
    	return $result;
    }

    public function updateMyComplaint($data, $user_id) {
    	$file = $this->uploadFile();
		$file = json_decode($file);

		if($file->success && $file->file) {
			$result = $this->conn->query("UPDATE complaint SET complaint = '".$data['complaint']."', purok_id = '".$data['purok']."', complaint_type_id = '".$data['complaint_type']."', description = '".$data['description']."', file_upload = '".$file->file."' WHERE complaint_id = '".$data['complaint_id']."' AND user_id = '".$user_id."'");
    	    return $result;
		} else {
		    if($file->errors) {
               return $file;
		    } else {
		    	$result = $this->conn->query("UPDATE complaint SET complaint = '".$data['complaint']."', purok_id = '".$data['purok']."', complaint_type_id = '".$data['complaint_type']."', description = '".$data['description']."' WHERE complaint_id = '".$data['complaint_id']."' AND user_id = '".$user_id."'");
    	       return $result;
		    }
		}
    }

    public function uploadFile() {
    	if($_FILES['file']['name']){
	    	$target_dir = "../uploads/complaints/";
			$target_file = $target_dir . basename($_FILES["file"]["name"]);
			$uploadOk = 1;
			$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
			$error = array();
		    $upload = "";

			// Check if file already exists
			if (file_exists($target_file)) {
			  unlink($target_file);
			}

			// Check file size
			if ($_FILES["file"]["size"] > 10000000) {
			  $error[] = "Sorry, your file is too large.";
			  $uploadOk = 0;
			}

			// Allow certain file formats
			if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
			&& $imageFileType != "gif" ) {
			  $error[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
			  $uploadOk = 0;
			}

			// Check if $uploadOk is set to 0 by an error
			if ($uploadOk == 0) {
			  $error[] = "Sorry, your file was not uploaded.";
			// if everything is ok, try to upload file
			} else {
			  if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
	            $upload = $target_file;
			  } else {
			    $error[] = "Sorry, there was an error uploading your file.";
			  }
			}

			if(!empty($upload)) {
				return json_encode(['success' => true, 'file' => $upload]);
			} else {
				return json_encode(['success' => false, 'errors' => $error]);
			}
	    } else {
	        return json_encode(['success' => true, 'file' => '']);
	    }
    }

    public function getAllComplainant() {
    	$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE $this->table_name.user_id = user.user_id AND $this->table_name.status = 1";
    	$result = $this->conn->query($query);

    	return $result;
    }
}

class Purok {
	public $conn;
	public $table_name;
	public $profile;
	public $errors;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'purok';
	    $this->errors = array();
	}

	public function getAllPuroks() {
		$query = "SELECT * FROM $this->table_name ORDER BY id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function add($data) {
		$query = "INSERT INTO $this->table_name(purok, description) VALUES('".$data['purok']."','".$data['description']."')";
		$result = $this->conn->query($query);

		return $result;
	}

	public function edit($data) {
		$query = "UPDATE $this->table_name SET purok = '".$data['purok']."', description = '".$data['description']."' WHERE id = '".$data['id']."'";
		$result = $this->conn->query($query);

		return $result;
	}

	public function delete($id) {
		$query = "DELETE FROM $this->table_name WHERE id = $id";
		$result = $this->conn->query($query);

		return $result;
	}
}

class ComplaintType {
	public $conn;
	public $table_name;
	public $profile;
	public $errors;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'complaint_type';
	    $this->errors = array();
	}

	public function getAllComplaintType() {
		$query = "SELECT * FROM $this->table_name ORDER BY id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function add($data) {
		$query = "INSERT INTO $this->table_name(type, description) VALUES('".$data['type']."','".$data['description']."')";
		$result = $this->conn->query($query);

		return $result;
	}

	public function edit($data) {
		$query = "UPDATE $this->table_name SET type = '".$data['type']."', description = '".$data['description']."' WHERE id = '".$data['id']."'";
		$result = $this->conn->query($query);

		return $result;
	}

	public function delete($id) {
		$query = "DELETE FROM $this->table_name WHERE id = $id";
		$result = $this->conn->query($query);

		return $result;
	}
}

class HearingSchedules {
	public $conn;
	public $table_name;
	public $errors;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'hearing_schedules';
	    $this->errors = array();
	}

	public function getAllHearingSchedules() {
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id ORDER BY updated_at DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllCancelledHearingSchedules() {
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id AND $this->table_name.status = 2 ORDER BY updated_at DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllPendingHearingSchedules() {
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id AND $this->table_name.status = 0 ORDER BY updated_at DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllHearingSchedulesByStatus($status) {
		if($status == 3) {
			$status = 0;
		}
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id AND status = $status ORDER BY updated_at DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllUserHearingSchedules($user_id) {
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id AND $this->table_name.user_id = $user_id ORDER BY id DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getUserHearingSchedulesByStatus($user_id, $status) {
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id AND $this->table_name.user_id = $user_id AND status = $status ORDER BY updated_at DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getUserHearingSchedules($user_id) {
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id AND $this->table_name.user_id = $user_id ORDER BY id DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllUserApprovedHearingSchedules($user_id) {
        $query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id AND $this->table_name.user_id = $user_id AND $this->table_name.status = 1 ORDER BY id DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllUserPendingHearingSchedules($user_id) {
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id AND $this->table_name.user_id = $user_id AND $this->table_name.status = 0 ORDER BY id DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllUserCancelledHearingSchedules($user_id) {
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id AND $this->table_name.user_id = $user_id AND $this->table_name.status = 2 ORDER BY id DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function updateStatus($data) {
		$status = $data['status'];
		$date = date('Y-m-d h:i:s');
        $query = "UPDATE $this->table_name SET status = $status, remarks = '".$data['remarks']."', updated_at = '".$date."' WHERE id = '".$data['id']."'";
		$result = $this->conn->query($query);

		return $result;
	}

	public function add($data) {
        $schedule_date = $data['schedule_date'].' '.$data['time'];

        $query = "INSERT INTO $this->table_name(user_id, name, description, schedule_date ) VALUES('".$data['user_id']."','".$data['name']."','".$data['description']."', '".$schedule_date."')";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllApprovedHearings() {

        $query = "SELECT * FROM $this->table_name WHERE status = 1";
		$result = $this->conn->query($query);

		return $result->num_rows;
	}

	public function getAllPendingHearings() {

        $query = "SELECT * FROM $this->table_name WHERE status = 1";
		$result = $this->conn->query($query);

		return $result->num_rows;
	}

	public function getAllCancelledHearings() {

        $query = "SELECT * FROM $this->table_name WHERE status = 1";
		$result = $this->conn->query($query);

		return $result->num_rows;
	}

}

class Message {
	public $conn;
	public $table_name;
	public $errors;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'message';
	    $this->errors = array();
	}

	public function message($data) {
		$database = new Database();

		$user_id = intval($data['user_id']);
		$friend_id = intval($data['friend_id']);
		$message = $database->escapeString($data['message']);

		$query = "INSERT INTO `".$this->table_name."`(user_id, friend_id, message) VALUES($user_id, $friend_id, '".$message."')";
		$result = $database->emteDirectQuery($query, 'insert');

		$message_id = $database->last_insert_id;
 
        if($message_id) {
        	$database = new Database();

        	$query = "SELECT `message`.* FROM `message` WHERE user_id = $user_id OR friend_id = $user_id AND status = 0 ORDER BY message_id DESC";
		    $result = $database->emteDirectQuery($query, 'select');

		    return $result;
        }
	}

	public function getMessage($message_id, $user_id) {
        $query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE $this->table_name.message_id = $message_id OR $this->table_name.user_id = $user_id GROUP BY message ORDER BY message_id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllMessages() {
        $query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE user.user_id = $this->table_name.user_id GROUP BY $this->table_name.user_id ORDER BY message_id DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getMessages($user_id) {
        $database = new Database();

    	$query = "SELECT `users`.*, `".$this->table_name."`.* FROM `users`,`".$this->table_name."` WHERE `".$this->table_name."`.friend_id = `users`.user_id AND `".$this->table_name."`.user_id = $user_id GROUP BY `".$this->table_name."`.friend_id ";
	    $result = $database->emteDirectQuery($query, 'select');

	    if($result) {
	    	return $result;
	    } else {
	    	$database = new Database();

	    	$query = "SELECT `users`.*, `".$this->table_name."`.* FROM `users`,`".$this->table_name."` WHERE `".$this->table_name."`.user_id = `users`.user_id AND `".$this->table_name."`.user_id != $user_id AND `".$this->table_name."`.friend_id = $user_id GROUP BY `".$this->table_name."`.user_id ";
	        $result = $database->emteDirectQuery($query, 'select');

	        return $result;
	    }
	}

	public function getAllUserMessage($user_id) {
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE $this->table_name.user_id = $user_id GROUP BY message ORDER BY reply_id DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function sendReply($data) {
		$query = "INSERT INTO $this->table_name(user_id, reply_id, message) VALUES('".$data['user_id']."','".$data['reply_id']."','".$data['reply']."')";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getReply($reply_id) {
		$query = "SELECT $this->table_name.*, user.* FROM $this->table_name, user WHERE $this->table_name.reply_id = 11 GROUP BY $this->table_name ORDER BY message_id DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function sendMessage($data) {
		$query = "INSERT INTO $this->table_name(user_id, message,created_at) VALUES('".$data['user_id']."','".$data['message']."','".date('Y-m-d h:i:s')."')";
		$result = $this->conn->query($query);

		return $result;
	}
}

class IncidentType {
	public $conn;
	public $table_name;
	public $profile;
	public $errors;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'incident_type';
	    $this->errors = array();
	}

	public function getAllIncidentType() {
		$query = "SELECT * FROM $this->table_name ORDER BY id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function add($data) {
		$query = "INSERT INTO $this->table_name(type, description) VALUES('".$data['type']."','".$data['description']."')";
		$result = $this->conn->query($query);

		return $result;
	}

	public function edit($data) {
		$query = "UPDATE $this->table_name SET type = '".$data['type']."', description = '".$data['description']."' WHERE id = '".$data['id']."'";
		$result = $this->conn->query($query);

		return $result;
	}

	public function delete($id) {
		$query = "DELETE FROM $this->table_name WHERE id = $id";
		$result = $this->conn->query($query);

		return $result;
	}
}

class Incident {
	public $conn;
	public $table_name;
	public $profile;
	public $errors;
	public $file;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'incident_reports';
	    $this->errors = array();
	}

	public function add($data, $user_id) {
		$file = $this->uploadFile();
		$file = json_decode($file);
        $date = date_create($data['incident_date']);
        $incident_date = date_format($date, 'Y-m-d h:i');

		if($file->success && $file->file) {
			$query = "INSERT INTO $this->table_name(user_id, purok_id, incident_type_id, incident, description, file_upload, incident_date) VALUES($user_id,'".$data['purok']."','".$data['incident_type']."','".$data['incident']."','".$data['description']."' ,'".$file->file."', '".$incident_date."')";
	        $result = $this->conn->query($query);

	        return $result;
		} else {
		    
		    if(isset($file->errors)) {
               return $file;
		    } else {
		    	$query = "INSERT INTO $this->table_name(user_id, purok_id, incident_type_id, incident, description,incident_date) VALUES($user_id,'".$data['purok']."','".$data['incident_type']."','".$data['incident']."','".$data['description']."','".$data['incident_date']."')";
		        $result = $this->conn->query($query);

		        return $result;
		    }
		}
	}

    public function getIncidents($user_id) {
    	$query = "SELECT $this->table_name.*, $this->table_name.id as 'case_number', $this->table_name.created_at 'date_created', purok.*, incident_type.*, $this->table_name.description as 'incident_description', $this->table_name.id as 'incident_id' FROM $this->table_name, purok, incident_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.incident_type_id = incident_type.id AND $this->table_name.user_id = $user_id ORDER BY $this->table_name.created_at DESC";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getIncidentsByStatus($user_id, $status) {
    	$query = "SELECT $this->table_name.*, purok.*, incident_type.*, $this->table_name.description as 'incident_description', $this->table_name.incident_id as 'incident_id' FROM $this->table_name, purok, incident_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.incident_type_id = incident_type.id AND $this->table_name.user_id = $user_id AND $this->table_name.status = $status";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllIncidents() {
    	$query = "SELECT $this->table_name.*, $this->table_name.id as 'case_number', purok.*, incident_type.*, $this->table_name.description as 'incident_description', $this->table_name.id as 'incident_id' FROM $this->table_name, purok, incident_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.incident_type_id = incident_type.id";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllIncidentsByStatus($status) {
    	$query = "SELECT $this->table_name.*, $this->table_name.id as 'case_number', purok.*, incident_type.*, $this->table_name.description as 'incident_description', $this->table_name.id as 'incident_id' FROM $this->table_name, purok, incident_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.incident_type_id = incident_type.id AND $this->table_name.status = $status";
        $result = $this->conn->query($query);
        return $result;
    }

    public function getAllUserApprovedIncidents($user_id) {
        $query = "SELECT $this->table_name.*, purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.user_id = $user_id AND $this->table_name.status = 1";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllUserPendingIncidents($user_id) {
        $query = "SELECT $this->table_name.*, purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.user_id = $user_id AND $this->table_name.status = 0";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllUserCancelledIncidents($user_id) {
        $query = "SELECT $this->table_name.*, purok.*, complaint_type.*, $this->table_name.description as 'complaint_description' FROM $this->table_name, purok, complaint_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.complaint_type_id = complaint_type.id AND $this->table_name.user_id = $user_id AND $this->table_name.status = 2";
        $result = $this->conn->query($query);

        return $result;
    }

    public function getAllApprovedIncidents() {
    	$query = "SELECT $this->table_name.*, purok.*, incident_type.*, $this->table_name.description as 'incident_description', $this->table_name.id as 'incident_id' FROM $this->table_name, purok, incident_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.incident_type_id = incident_type.id AND $this->table_name.status = 1";
        $result = $this->conn->query($query);

        return $result->num_rows;
    }

    public function getAllPendingIncidents() {
    	$query = "SELECT $this->table_name.*, purok.*, incident_type.*, $this->table_name.description as 'incident_description', $this->table_name.id as 'incident_id' FROM $this->table_name, purok, incident_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.incident_type_id = incident_type.id AND $this->table_name.status = 0";
        $result = $this->conn->query($query);

        return $result->num_rows;
    }

    public function getAllCancelledIncidents() {
    	$query = "SELECT $this->table_name.*, purok.*, incident_type.*, $this->table_name.description as 'incident_description', $this->table_name.id as 'incident_id' FROM $this->table_name, purok, incident_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.incident_type_id = incident_type.id AND $this->table_name.status = 2";
        $result = $this->conn->query($query);

        return $result->num_rows;
    }

    public function getPendingIncidents() {
    	$query = "SELECT $this->table_name.*, purok.*, incident_type.*, $this->table_name.description as 'incident_description', $this->table_name.id as 'incident_id' FROM $this->table_name, purok, incident_type WHERE $this->table_name.purok_id = purok.id AND $this->table_name.incident_type_id = incident_type.id AND $this->table_name.status = 0";
        
        $result = $this->conn->query($query);

        return $result;
    }

    public function delete($id) {
    	$query = "DELETE FROM $this->table_name WHERE id = $id";
    	$result = $this->conn->query($query);

    	return $result;
    }

    public function updateStatus($data) {
    	$status = $data['status'];
    	$id = $data['id'];
    	$result = $this->conn->query("UPDATE $this->table_name SET status = '$status', remarks = '".$data['remarks']."', updated_at = '".date('Y-m-d h:i:s')."' WHERE id = $id");
        
    	return $result;
    }

    public function getIncidentById($id) {
    	$result = $this->conn->query("SELECT * FROM $this->table_name WHERE id = $id");
    	return $result;
    }

    public function updateMyIncident($data, $user_id) {
    	$file = $this->uploadFile();
		$file = json_decode($file);
        $date = date_create($data['incident_date']);
        $incident_date = date_format($date, 'Y-m-d h:i');

		if($file->success && $file->file) {
			$result = $this->conn->query("UPDATE $this->table_name SET incident = '".$data['incident']."', purok_id = '".$data['purok']."', incident_type_id = '".$data['incident_type']."', description = '".$data['description']."', file_upload = '".$file->file."', incident_date = '".$incident_date."' WHERE id = '".$data['id']."' AND user_id = '".$user_id."'");
    	    return $result;
		} else {
		    if($file->errors) {
               return $file;
		    } else {
		    	$result = $this->conn->query("UPDATE $this->table_name SET incident = '".$data['incident']."', purok_id = '".$data['purok']."', incident_type_id = '".$data['incident_type']."', description = '".$data['description']."', incident_date = '".$incident_date."' WHERE id = '".$data['id']."' AND user_id = '".$user_id."'");
    	       return $result;
		    }
		}
    }

    public function uploadFile() {
    	if($_FILES['file']['name']){
	    	$target_dir = "../uploads/incidents/";
			$target_file = $target_dir . basename($_FILES["file"]["name"]);
			$uploadOk = 1;
			$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
			$error = array();
		    $upload = "";

			// Check if file already exists
			if (file_exists($target_file)) {
			  unlink($target_file);
			}

			// Check file size
			if ($_FILES["file"]["size"] > 10000000) {
			  $error[] = "Sorry, your file is too large.";
			  $uploadOk = 0;
			}

			// Allow certain file formats
			if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
			&& $imageFileType != "gif" ) {
			  $error[] = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
			  $uploadOk = 0;
			}

			// Check if $uploadOk is set to 0 by an error
			if ($uploadOk == 0) {
			  $error[] = "Sorry, your file was not uploaded.";
			// if everything is ok, try to upload file
			} else {
			  if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
	            $upload = $target_file;
			  } else {
			    $error[] = "Sorry, there was an error uploading your file.";
			  }
			}

			if(!empty($upload)) {
				return json_encode(['success' => true, 'file' => $upload]);
			} else {
				return json_encode(['success' => false, 'errors' => $error]);
			}
	    } else {
	        return json_encode(['success' => true, 'file' => '']);
	    }
    }
}

class UserType {
	public $conn;
	public $table_name;
	public $errors;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'user_type';
	    $this->errors = array();
	}

	public function getTypes() {
		$query = "SELECT * FROM $this->table_name GROUP BY id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function add($data) {
		$query = "INSERT INTO $this->table_name(type) VALUES('".$data['type']."')";
		$result = $this->conn->query($query);

		return $result;
	}

	public function edit($data) {
		$query = "UPDATE $this->table_name SET field = '".$data['type']."' WHERE id = '".$data['id']."'";
		$result = $this->conn->query($query);

		return $result;
	}

	public function delete($id) {
		$query = "DELETE FROM $this->table_name WHERE id = $id";
		$result = $this->conn->query($query);

		return $result;
	}
}

class Settings {
	public $conn;
	public $table_name;
	public $errors;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'settings';
	    $this->errors = array();
	}

	public function getSettings() {
		$query = "SELECT * FROM $this->table_name";
		$result = $this->conn->query($query);

		return $result->fetch_assoc();
	}

	public function add($data) {
		$result = $this->checkIfExist($data['field']);
		if($result) {
            $this->edit($data);
		} else {
			$query = "INSERT INTO $this->table_name(field, value) VALUES('".$data['field']."','".$data['value']."')";
			$result = $this->conn->query($query);

			return $result;
		}
	}

	public function edit($data) {
		$query = "UPDATE $this->table_name SET value = '".$data['value']."' WHERE id = '".$data['field']."'";
		$result = $this->conn->query($query);

		return $result;
	}

	public function delete($id) {
		$query = "DELETE FROM $this->table_name WHERE id = $id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function checkIfExist($id) {
        $query = "SELECT * FROM $this->table_name WHERE field = $id";
		$result = $this->conn->query($query);

		return $result->num_rows;
	}
}

class CaseReport {
	public $conn;
	public $table_name;
	public $errors;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'case_reports';
	    $this->errors = array();
	}

	public function getAllCaseReports() {
		$query = "SELECT $this->table_name.*, complaint.complaint_id as 'case_number', $this->table_name.id as 'case_report_id', user.*, complaint.complaint as 'for_complaint', $this->table_name.complaint as 'complaints' FROM $this->table_name, user, complaint WHERE user.user_id = $this->table_name.user_id AND $this->table_name.complaint_id = complaint.complaint_id GROUP BY id ORDER BY $this->table_name.updated_at DESC";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllCaseReportsByDate($data) {
		if(isset($data['from']) && isset($data['to'])) {
			$query = "SELECT $this->table_name.*, complaint.complaint_id as 'case_number', $this->table_name.id as 'case_report_id', user.*, complaint.complaint as 'for_complaint', $this->table_name.complaint as 'complaints' FROM $this->table_name, user, complaint WHERE user.user_id = $this->table_name.user_id AND $this->table_name.complaint_id = complaint.complaint_id AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') BETWEEN '".$data['from']."' AND '".$data['to']."' GROUP BY id ORDER BY $this->table_name.updated_at DESC";

		} else if(isset($data['from'])) {
		    $query = "SELECT $this->table_name.*, complaint.complaint_id as 'case_number', $this->table_name.id as 'case_report_id', user.*, complaint.complaint as 'for_complaint', $this->table_name.complaint as 'complaints' FROM $this->table_name, user, complaint WHERE user.user_id = $this->table_name.user_id AND $this->table_name.complaint_id = complaint.complaint_id AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') = '".$data['from']."' GROUP BY id ORDER BY $this->table_name.updated_at DESC";

		} else if(isset($data['to'])) {
		    $query = "SELECT $this->table_name.*, complaint.complaint_id as 'case_number', $this->table_name.id as 'case_report_id', user.*, complaint.complaint as 'for_complaint', $this->table_name.complaint as 'complaints' FROM $this->table_name, user, complaint WHERE user.user_id = $this->table_name.user_id AND $this->table_name.complaint_id = complaint.complaint_id AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') = '".$data['to']."' GROUP BY id ORDER BY $this->table_name.updated_at DESC";

		} else {
			$query = "SELECT $this->table_name.*, complaint.complaint_id as 'case_number', $this->table_name.id as 'case_report_id', user.*, complaint.complaint as 'for_complaint', $this->table_name.complaint as 'complaints' FROM $this->table_name, user, complaint WHERE user.user_id = $this->table_name.user_id AND $this->table_name.complaint_id = complaint.complaint_id GROUP BY id ORDER BY $this->table_name.updated_at DESC";
		}
		
		$result = $this->conn->query($query);

		return $result;
	}

	public function add($data) {
		$query = "INSERT INTO $this->table_name(user_id, complaint_id, respondents, complaint) VALUES('".$data['user_id']."','".$data['complaint_id']."','".$data['respondents']."','".$data['complaint']."')";
		$result = $this->conn->query($query);

		return $this->conn->insert_id;
	}

	public function edit($data) {
		$query = "UPDATE $this->table_name SET user_id = '".$data['user_id']."', complaint_id = '".$data['complaint_id']."', respondents = '".$data['respondents']."', complaint = '".$data['complaint']."', updated_at = '".date('Y-m-d h:i:s')."' WHERE id = '".$data['id']."'";
		$result = $this->conn->query($query);

		return $result;
	}

	public function delete($id) {
		$query = "DELETE FROM $this->table_name WHERE id = $id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getCaseReport($id) {
		$query = "SELECT $this->table_name.*, $this->table_name.id as 'case_report_id', user.*, complaint.complaint as 'for_complaint', $this->table_name.complaint as 'complaints' FROM $this->table_name, user, complaint WHERE user.user_id = $this->table_name.user_id AND $this->table_name.complaint_id = complaint.complaint_id AND $this->table_name.id = $id";
		$result = $this->conn->query($query);

		return $result->fetch_assoc();
	}

}

class CaseResolutions {
	public $conn;
	public $table_name;
	public $errors;

	public function __construct()
	{
	    require 'db.php';
	    $this->conn = $conn;
	    $this->table_name = 'case_resolutions';
	    $this->errors = array();
	}

	public function getAllCaseResolutions() {
		$query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 0 GROUP BY id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllCaseResolutionsByDate($data) {
		if(isset($data['from']) && isset($data['to'])) {
			$query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 0 AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') BETWEEN '".$data['from']."' AND '".$data['to']."' GROUP BY id";
		
		} else if(isset($data['from'])) {
            $query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 0 AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') = '".$data['from']."' GROUP BY id";
		
		} else if(isset($data['to'])) {
            $query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 0 AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') = '".$data['to']."' GROUP BY id";
		
		} else {
			$query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 0 GROUP BY id";
		}
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllResolvedCases() {
		$query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 1 GROUP BY id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllResolvedCasesByDate($data) {
		if(isset($data['from']) && isset($data['to'])) {
			$query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 1 AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') BETWEEN '".$data['from']."' AND '".$data['to']."' GROUP BY id";
		
		} else if(isset($data['from'])) {
            $query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 1 AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') = '".$data['from']."' GROUP BY id";
		
		} else if(isset($data['to'])) {
            $query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 1 AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') = '".$data['to']."' GROUP BY id";
		
		} else {
			$query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 1 GROUP BY id";
		}
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllUnsolvedCases() {
		$query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 2 GROUP BY id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getAllUnsolvedCasesByDate($data) {
		if(isset($data['from']) && isset($data['to'])) {
			$query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 2 AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') BETWEEN '".$data['from']."' AND '".$data['to']."' GROUP BY id";
		
		} else if(isset($data['from'])) {
            $query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 2 AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') = '".$data['from']."' GROUP BY id";
		
		} else if(isset($data['to'])) {
            $query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 2 AND DATE_FORMAT($this->table_name.updated_at, '%Y-%m-%d') = '".$data['to']."' GROUP BY id";
		
		} else {
			$query = "SELECT $this->table_name.*, $this->table_name.complaint_id as 'case_number', $this->table_name.id as 'case_resolution_id', complaint.complaint as 'for_complaint', complaint.* FROM case_resolutions, complaint WHERE complaint.complaint_id = complaint.complaint_id AND $this->table_name.status = 2 GROUP BY id";
		}

		$result = $this->conn->query($query);

		return $result;
	}

	public function add($data) {
		$query = "INSERT INTO $this->table_name(complaint_id, officials, resolution) VALUES('".$data['complaint_id']."','".$data['officials']."','".$data['resolutions']."')";
		$result = $this->conn->query($query);
		return $this->conn->insert_id;
	}

	public function edit($data) {
		if(isset($data['status'])) {
			$query = "UPDATE $this->table_name SET complaint_id = '".$data['complaint_id']."', officials = '".$data['officials']."', resolution = '".$data['resolutions']."', status = '".$data['status']."' WHERE id = '".$data['id']."'";
		} else {
			$query = "UPDATE $this->table_name SET complaint_id = '".$data['complaint_id']."', officials = '".$data['officials']."', resolution = '".$data['resolutions']."' WHERE id = '".$data['id']."'";
		}
		$result = $this->conn->query($query);

		return $result;
	}

	public function delete($id) {
		$query = "DELETE FROM $this->table_name WHERE id = $id";
		$result = $this->conn->query($query);

		return $result;
	}

	public function getCaseResolution($id) {
		$query = "SELECT $this->table_name.*, $this->table_name.id as 'case_resolution_id', $this->table_name.complaint_id as 'case_number', complaint.complaint as 'for_complaint' FROM $this->table_name, complaint WHERE $this->table_name.complaint_id = complaint.complaint_id AND $this->table_name.id = $id";
		$result = $this->conn->query($query);

		return $result->fetch_assoc();
	}

	public function getOfficalById($id) {
		$query = "SELECT * FROM user WHERE user_id = $id";
		$result = $this->conn->query($query);

		return $result->fetch_assoc();
	}

}

?>