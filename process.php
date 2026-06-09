<?php  
require_once("include/initialize.php");

$action = (isset($_GET['action']) && $_GET['action'] != '') ? $_GET['action'] : '';

switch ($action) {
	case 'register':
		doRegister();
		break;  

	case 'login':
		doLogin();
		break; 
		
	case 'submitapplication':
		doSubmitApplication();
		break;
		
	case 'contact':
		doContact();
		break;
}

function doRegister(){
	global $mydb;

	if (isset($_POST['btnRegister'])) { 
		$applicant = new Applicants(); // Initialize the object
		$applicant->USERNAME = $_POST['USERNAME'];
		$applicant->PASS = sha1($_POST['PASS']);
		$applicant->create();

		$autonum = new Autonumber();
		$autonum->auto_update('APPLICANT');

		message("You are successfully registered to the site. You can login now!", "success");
		redirect("index.php?q=success");
	}
}

function doLogin(){
	if (isset($_POST['btnLogin'])) {
		$email = trim($_POST['USERNAME']);
		$upass  = trim($_POST['PASS']);
		$h_upass = sha1($upass);

		$applicant = new Applicants();
		$res = $applicant->applicantAuthentication($email, $h_upass);

		if ($res == true) {
			message("You are now successfully logged in!", "success");
			redirect(web_root."applicant/");
		} else {
			message("Account does not exist! Please contact the Administrator.", "error");
			redirect("index.php?q=login");
		}
	}
}

function doSubmitApplication(){
	global $mydb;
	
	if (isset($_POST['submit'])) {
		$jobid = $_GET['JOBID'];
		
		// Check if user is logged in
		if (isset($_SESSION['APPLICANTID'])) {
			// User is logged in, just submit application
			$applicantid = $_SESSION['APPLICANTID'];
			$applicant = new Applicants();
			$applicant_info = $applicant->single_applicant($applicantid);
			$applicant_name = $applicant_info->FNAME . ' ' . $applicant_info->LNAME;
			
		} else {
			// User is not logged in, create new applicant first
			$applicant = new Applicants();
			
			// Set all the form data
			$applicant->FNAME = $_POST['FNAME'];
			$applicant->LNAME = $_POST['LNAME'];
			$applicant->MNAME = $_POST['MNAME'];
			$applicant->ADDRESS = $_POST['ADDRESS'];
			$applicant->SEX = $_POST['optionsRadios'];
			$applicant->CIVILSTATUS = $_POST['CIVILSTATUS'];
			$applicant->BIRTHPLACE = $_POST['BIRTHPLACE'];
			$applicant->CONTACTNO = $_POST['TELNO'];
			$applicant->EMAILADDRESS = $_POST['EMAILADDRESS'];
			$applicant->USERNAME = $_POST['USERNAME'];
			$applicant->PASS = sha1($_POST['PASS']);
			$applicant->DEGREE = $_POST['DEGREE'];
			
			// Calculate age and birthdate
			$month = $_POST['month'];
			$day = $_POST['day'];
			$year = $_POST['year'];
			$birthdate = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
			$applicant->BIRTHDATE = $birthdate;
			
			$today = new DateTime();
			$birth = new DateTime($birthdate);
			$age = $today->diff($birth)->y;
			$applicant->AGE = $age;
			
			// Create the applicant
			if ($applicant->create()) {
				$applicantid = $mydb->insert_id();
				$applicant_name = $_POST['FNAME'] . ' ' . $_POST['LNAME'];
				
				// Update auto number
				$autonum = new Autonumber();
				$autonum->auto_update('APPLICANT');
				
				// Set session
				$_SESSION['APPLICANTID'] = $applicantid;
				$_SESSION['USERNAME'] = $_POST['USERNAME'];
			} else {
				message("Error creating applicant account!", "error");
				redirect("index.php?q=applicationform&job=" . $jobid);
				return;
			}
		}
		
		// Now submit the job application
		$jobregistration = new JobRegistration();
		$jobregistration->COMPANYID = getCompanyIdByJobId($jobid);
		$jobregistration->JOBID = $jobid;
		$jobregistration->APPLICANTID = $applicantid;
		$jobregistration->APPLICANT = $applicant_name;
		$jobregistration->REGISTRATIONDATE = date('Y-m-d');
		$jobregistration->REMARKS = 'Pending';
		$jobregistration->FILEID = '';
		$jobregistration->PENDINGAPPLICATION = 1;
		
		// Handle file upload
		if (isset($_FILES['picture']) && $_FILES['picture']['error'] == 0) {
			$target_dir = "photos/";
			$target_file = $target_dir . basename($_FILES["picture"]["name"]);
			
			if (move_uploaded_file($_FILES["picture"]["tmp_name"], $target_file)) {
				// File uploaded successfully, save to attachment table
				$attachment = new AttachmentFile();
				$attachment->JOBID = $jobid;
				$attachment->FILE_NAME = 'Resume';
				$attachment->FILE_LOCATION = $target_file;
				$attachment->USERATTACHMENTID = $applicantid;
				$attachment->FILEID = generateFileId();
				
				if ($attachment->create()) {
					$jobregistration->FILEID = $attachment->FILEID;
				}
			}
		}
		
		if ($jobregistration->create()) {
			message("Your application has been submitted successfully!", "success");
			redirect("index.php?q=success");
		} else {
			message("Error submitting application!", "error");
			redirect("index.php?q=applicationform&job=" . $jobid);
		}
	}
}

function getCompanyIdByJobId($jobid) {
	global $mydb;
	$mydb->setQuery("SELECT COMPANYID FROM tbljob WHERE JOBID = '$jobid'");
	$result = $mydb->loadSingleResult();
	return $result ? $result->COMPANYID : 0;
}

function generateFileId() {
	global $mydb;
	$autonum = new Autonumber();
	$autonum->auto_update('FILEID');
	$mydb->setQuery("SELECT AUTOEND FROM tblautonumbers WHERE AUTOKEY = 'FILEID'");
	$result = $mydb->loadSingleResult();
	return $result ? $result->AUTOEND : rand(1000000, 9999999);
}

function doContact(){
	global $mydb;
	
	if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['subject']) && isset($_POST['message'])) {
		// Create contact table if it doesn't exist
		$mydb->setQuery("CREATE TABLE IF NOT EXISTS tblcontact (
			ID int(11) NOT NULL AUTO_INCREMENT,
			NAME varchar(255) NOT NULL,
			EMAIL varchar(255) NOT NULL,
			SUBJECT varchar(255) NOT NULL,
			MESSAGE text NOT NULL,
			DATESUBMITTED datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (ID)
		)");
		$mydb->executeQuery();
		
		// Insert contact form data
		$name = $mydb->escape_value($_POST['name']);
		$email = $mydb->escape_value($_POST['email']);
		$subject = $mydb->escape_value($_POST['subject']);
		$message = $mydb->escape_value($_POST['message']);
		
		$mydb->setQuery("INSERT INTO tblcontact (NAME, EMAIL, SUBJECT, MESSAGE) VALUES ('$name', '$email', '$subject', '$message')");
		
		if ($mydb->executeQuery()) {
			message("Thank you for contacting us! We will get back to you soon.", "success");
			redirect("index.php?q=success");
		} else {
			message("Error sending message. Please try again.", "error");
			redirect("index.php?q=Contact");
		}
	} else {
		message("Please fill in all required fields.", "error");
		redirect("index.php?q=Contact");
	}
}
?>