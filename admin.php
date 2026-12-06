<?php
include 'db.php';

// Debug: Check database connection
if (!$conn) {
    die("Database connection failed!");
}

// Debug: Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'account_applications'");
if (!$tableCheck || $tableCheck->num_rows === 0) {
    echo "<div style='background:red; color:white; padding:20px; margin:20px;'>";
    echo "<h2>ERROR: account_applications table not found!</h2>";
    echo "<p>This table needs to be created first. Please submit an account application form to create it.</p>";
    echo "</div>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="ph.css">
<link rel="stylesheet" href="admin.css">
<style>
:root { --brand:#fd7e14; --bg:#f6f8fa; --text:#333; --card:#ffffff; --border:#e5e7eb; --muted:#6b7280; }
body { font-family: 'Open Sans', sans-serif; background: var(--bg); color: var(--text); }
.header { display:flex; align-items:center; justify-content:space-between; margin-bottom: 16px; max-width:1200px; margin-left:auto; margin-right:auto; padding:24px; }
.header h1 { margin:0; font-weight: 800; }
</style>
</head>
<body>
	<div class="header">
		<h1>Admin Dashboard</h1>
		<div>
			<a href="phph.php#home" style="text-decoration:none;"><button class="ghost"><i class="fa-solid fa-house"></i> Home</button></a>
			<a href="logout.php" style="text-decoration:none;"><button class="secondary"><i class="fa-solid fa-right-from-bracket"></i> Logout</button></a>
		</div>
	</div>

	<div class="admin-container">
		<div class="admin-layout">
			<aside class="sidebar">
				<h3 class="title">Navigation</h3>
				<?php
				$__accNavCount = 0; $__cardNavCount = 0; $__loanNavCount = 0;
				
				// Check database connection
				if (!$conn) {
					echo '<p style="color:red;">Database connection failed!</p>';
				} else {
					// Get account applications count
					$__r = $conn->query("SELECT COUNT(*) c FROM account_applications");
					if ($__r === false) {
						echo '<p style="color:red;">Error querying account_applications: ' . $conn->error . '</p>';
					} else {
						if ($__row = $__r->fetch_assoc()) {
							$__accNavCount = (int)$__row['c'];
						}
					}
					
					// Get card applications count
					$__r2 = $conn->query("SELECT COUNT(*) c FROM card_applications");
					if ($__r2 === false) {
						echo '<p style="color:red;">Error querying card_applications: ' . $conn->error . '</p>';
					} else {
						if ($__row2 = $__r2->fetch_assoc()) {
							$__cardNavCount = (int)$__row2['c'];
						}
					}
					// Get loan applications count (tolerate missing table)
					$loanTableExists = false;
					$__loanTableCheck = $conn->query("SHOW TABLES LIKE 'loan_applications'");
					if ($__loanTableCheck && $__loanTableCheck->num_rows > 0) { $loanTableExists = true; }
					if ($loanTableExists) {
						$__r3 = $conn->query("SELECT COUNT(*) c FROM loan_applications");
						if ($__r3 && ($__row3 = $__r3->fetch_assoc())) { $__loanNavCount = (int)$__row3['c']; }
					} else {
						$__loanNavCount = 0;
					}
				}
				?>
				<ul class="nav-list">
					<li><button id="nav-default" class="ghost" onclick="setActive(this); showDefault();"><i class="fa-regular fa-square"></i> Default</button></li>
					<li><button id="nav-login" onclick="setActive(this); showSection('loginData');"><i class="fa-solid fa-right-to-bracket"></i> View Login Data</button></li>
					<li><button id="nav-reg" onclick="setActive(this); showSection('registrationData');"><i class="fa-solid fa-user-plus"></i> View Registration Data</button></li>
					<li><button id="nav-contact" onclick="setActive(this); showSection('contactData');"><i class="fa-solid fa-envelope"></i> View Contact Data</button></li>
					<li><button id="nav-cards" type="button" onclick="showSection('cardApplications'); setActive(this);"><i class="fa-solid fa-id-card"></i> View Card Applications <span class="nav-badge"><?php echo $__cardNavCount; ?></span></button></li>
					<li><button id="nav-accounts" type="button" onclick="showSection('accountApplications'); setActive(this);"><i class="fa-solid fa-building-columns"></i> View Account Applications <span class="nav-badge"><?php echo $__accNavCount; ?></span></button></li>
					<li><button id="nav-loans" type="button" onclick="showSection('loanApplications'); setActive(this);"><i class="fa-solid fa-sack-dollar"></i> View Loan Applications <span class="nav-badge"><?php echo $__loanNavCount; ?></span></button></li>
				</ul>
			</aside> 

			<main class="content-area">

<!-- Default Dashboard Section -->
<div id="defaultDashboard" class="section">
	<h2 style="margin:0 0 16px 0; color:var(--brand);">Welcome to Admin Dashboard</h2>
	
	<!-- Time Period Selector -->
	<div style="margin-bottom:24px; display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
		<span style="color:var(--muted); font-weight:600;">Time Period:</span>
		<button type="button" class="time-btn active" onclick="changeTimePeriod('today')">Today</button>
		<button type="button" class="time-btn" onclick="changeTimePeriod('week')">This Week</button>
		<button type="button" class="time-btn" onclick="changeTimePeriod('month')">This Month</button>
		<button type="button" class="time-btn" onclick="changeTimePeriod('year')">This Year</button>
	</div>
	
	<!-- Statistics Cards -->
	<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap:20px; margin-bottom:24px;">
		<div class="stat-card clickable" onclick="showSection('accountApplications'); setActive(document.getElementById('nav-accounts'));">
			<div class="stat-icon">
				<i class="fa-solid fa-building-columns"></i>
			</div>
			<div class="stat-content">
				<div class="stat-label">Account Applications</div>
				<div class="stat-value"><?php echo $__accNavCount; ?></div>
			</div>
		</div>
		<div class="stat-card clickable" onclick="showSection('cardApplications'); setActive(document.getElementById('nav-cards'));;">
			<div class="stat-icon">
				<i class="fa-solid fa-id-card"></i>
			</div>
			<div class="stat-content">
				<div class="stat-label">Card Applications</div>
				<div class="stat-value"><?php echo $__cardNavCount; ?></div>
			</div>
		</div>

		<div class="stat-card">
			<div class="stat-icon">
				<i class="fa-solid fa-right-to-bracket"></i>
			</div>
			<div class="stat-content">
				<div class="stat-label">Login Records</div>
				<div class="stat-value"><?php 
					$loginCount = 0;
					$loginRes = $conn->query("SELECT COUNT(*) c FROM logins");
					if ($loginRes && $row=$loginRes->fetch_assoc()) { $loginCount = (int)$row['c']; }
					echo $loginCount;
				?></div>
			</div>
		</div>
		<div class="stat-card">
			<div class="stat-icon">
				<i class="fa-solid fa-user-plus"></i>
			</div>
			<div class="stat-content">
				<div class="stat-label">User Registrations</div>
				<div class="stat-value"><?php 
					$regCount = 0;
					$regRes = $conn->query("SELECT COUNT(*) c FROM users");
					if ($regRes && $row=$regRes->fetch_assoc()) { $regCount = (int)$row['c']; }
					echo $regCount;
				?></div>
			</div>
		</div>
	</div>
	<p style="color:var(--muted); margin:0;">Use the navigation menu on the left to view specific data sections.</p>
</div>

<div id="loginData" class="section">
<h2 style="margin:0 0 8px 0;">Login Data</h2>
<form class="filter" method="GET">
	<input type="hidden" name="section" value="loginData">
	<input type="text" name="q" placeholder="Username or Email" value="<?php echo isset($_GET['section'])&&$_GET['section']==='loginData' ? htmlspecialchars($_GET['q']??'') : '';?>">
	<a href="#" onclick="openLoginFilterModal(); return false;">Filters</a>
	<button type="submit">Search</button>
	<a href="admin.php" style="text-decoration:none;"><button type="button" class="ghost">Reset</button></a>
</form>
<div id="loginFilterModal" class="modal-overlay" onclick="if(event.target===this) closeLoginFilterModal();">
	<div class="modal-content">
		<h3>Login Filters</h3>
		<form method="GET">
			<input type="hidden" name="section" value="loginData">
			<input type="hidden" name="q" value="<?php echo isset($_GET['q'])?htmlspecialchars($_GET['q']):''; ?>">
			<label>From <input type="date" name="from" value="<?php echo isset($_GET['from'])?htmlspecialchars($_GET['from']):''; ?>"></label>
			<label>To <input type="date" name="to" value="<?php echo isset($_GET['to'])?htmlspecialchars($_GET['to']):''; ?>"></label>
			<label>Sort
				<select name="sort">
					<option value="desc" <?php if((($_GET['sort']??'desc')==='desc')) echo 'selected';?>>Newest</option>
					<option value="asc" <?php if((($_GET['sort']??'')==='asc')) echo 'selected';?>>Oldest</option>
				</select>
			</label>
			<div class="modal-actions">
				<button type="button" class="ghost" onclick="closeLoginFilterModal();">Cancel</button>
				<button type="submit">Apply Filters</button>
			</div>
		</form>
	</div>
</div>
<?php
$loginWhere = "1=1";
$loginHasFilter = false;
if ((isset($_GET['section']) && $_GET['section']==='loginData')) {
	if (!empty($_GET['q'])) { $q = $conn->real_escape_string($_GET['q']); $loginWhere .= " AND (u.username LIKE '%$q%' OR u.email LIKE '%$q%')"; $loginHasFilter = true; }
	if (!empty($_GET['from'])) { $from = $conn->real_escape_string($_GET['from']); $loginWhere .= " AND DATE(l.login_time) >= '$from'"; $loginHasFilter = true; }
	if (!empty($_GET['to'])) { $to = $conn->real_escape_string($_GET['to']); $loginWhere .= " AND DATE(l.login_time) <= '$to'"; $loginHasFilter = true; }
	$loginSort = (isset($_GET['sort']) && $_GET['sort']==='asc') ? 'ASC' : 'DESC';
} else { $loginSort = 'DESC'; }
?>
<div class="table-wrap">
<table>
<tr>
    <th>Username</th>
    <th>Email</th>
    <th>Login Time</th>
</tr>
<?php
$loginSql = "
    SELECT u.username, u.email, l.login_time 
    FROM logins l
    JOIN users u ON l.user_id = u.id
    WHERE $loginWhere
    ORDER BY l.login_time $loginSort
";
$loginResult = $conn->query($loginSql);
if ($loginResult && $loginResult->num_rows > 0) {
    while ($row = $loginResult->fetch_assoc()) {
        echo "<tr>
                <td>{$row['username']}</td>
                <td>{$row['email']}</td>
                <td>{$row['login_time']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No login records found</td></tr>";
}
?>
</table>
</div>
</div>

<div id="registrationData" class="section">
<h2 style="margin:0 0 8px 0;">Registration Data</h2>
<form class="filter" method="GET">
	<input type="hidden" name="section" value="registrationData">
	<input type="text" name="q" placeholder="Username or Email" value="<?php echo isset($_GET['section'])&&$_GET['section']==='registrationData' ? htmlspecialchars($_GET['q']??'') : '';?>">
	<a href="#" onclick="openRegFilterModal(); return false;">Filters</a>
	<button type="submit">Search</button>
	<a href="admin.php" style="text-decoration:none;"><button type="button" class="ghost">Reset</button></a>
</form>
<div id="regFilterModal" class="modal-overlay" onclick="if(event.target===this) closeRegFilterModal();">
	<div class="modal-content">
		<h3>Registration Filters</h3>
		<form method="GET">
			<input type="hidden" name="section" value="registrationData">
			<input type="hidden" name="q" value="<?php echo isset($_GET['q'])?htmlspecialchars($_GET['q']):''; ?>">
			<label>From <input type="date" name="from" value="<?php echo isset($_GET['from'])?htmlspecialchars($_GET['from']):''; ?>"></label>
			<label>To <input type="date" name="to" value="<?php echo isset($_GET['to'])?htmlspecialchars($_GET['to']):''; ?>"></label>
			<label>Sort
				<select name="sort">
					<option value="desc" <?php if((($_GET['sort']??'desc')==='desc')) echo 'selected';?>>Newest</option>
					<option value="asc" <?php if((($_GET['sort']??'')==='asc')) echo 'selected';?>>Oldest</option>
				</select>
			</label>
			<div class="modal-actions">
				<button type="button" class="ghost" onclick="closeRegFilterModal();">Cancel</button>
				<button type="submit">Apply Filters</button>
			</div>
		</form>
	</div>
</div>
<?php
$regWhere = "1=1";
$regHasFilter = false;
if ((isset($_GET['section']) && $_GET['section']==='registrationData')) {
	if (!empty($_GET['q'])) { $q = $conn->real_escape_string($_GET['q']); $regWhere .= " AND (username LIKE '%$q%' OR email LIKE '%$q%')"; $regHasFilter = true; }
	if (!empty($_GET['from'])) { $from = $conn->real_escape_string($_GET['from']); $regWhere .= " AND DATE(created_at) >= '$from'"; $regHasFilter = true; }
	if (!empty($_GET['to'])) { $to = $conn->real_escape_string($_GET['to']); $regWhere .= " AND DATE(created_at) <= '$to'"; $regHasFilter = true; }
	$regSort = (isset($_GET['sort']) && $_GET['sort']==='asc') ? 'ASC' : 'DESC';
} else { $regSort = 'DESC'; }
?>
<div class="table-wrap">
<table>
<tr>
    <th>Username</th>
    <th>Email</th>
    <th>Registration Time</th>
</tr>
<?php
$regSql = "
    SELECT username, email, created_at 
    FROM users
    WHERE $regWhere
    ORDER BY created_at $regSort
";
$regResult = $conn->query($regSql);
if ($regResult && $regResult->num_rows > 0) {
    while ($row = $regResult->fetch_assoc()) {
        echo "<tr>
                <td>{$row['username']}</td>
                <td>{$row['email']}</td>
                <td>{$row['created_at']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No registrations found</td></tr>";
}
?>
</table>
</div>
</div>

<div id="contactData" class="section">
<h2 style="margin:0 0 8px 0;">Contact Form Submissions</h2>
<form class="filter" method="GET">
	<input type="hidden" name="section" value="contactData">
	<input type="text" name="q" placeholder="Name/Email/Subject" value="<?php echo isset($_GET['section'])&&$_GET['section']==='contactData' ? htmlspecialchars($_GET['q']??'') : '';?>">
	<a href="#" onclick="openContactFilterModal(); return false;">Filters</a>
	<button type="submit">Search</button>
	<a href="admin.php" style="text-decoration:none;"><button type="button" class="ghost">Reset</button></a>
</form>
<div id="contactFilterModal" class="modal-overlay" onclick="if(event.target===this) closeContactFilterModal();">
	<div class="modal-content">
		<h3>Contact Filters</h3>
		<form method="GET">
			<input type="hidden" name="section" value="contactData">
			<input type="hidden" name="q" value="<?php echo isset($_GET['q'])?htmlspecialchars($_GET['q']):''; ?>">
			<label>From <input type="date" name="from" value="<?php echo isset($_GET['from'])?htmlspecialchars($_GET['from']):''; ?>"></label>
			<label>To <input type="date" name="to" value="<?php echo isset($_GET['to'])?htmlspecialchars($_GET['to']):''; ?>"></label>
			<label>Sort
				<select name="sort">
					<option value="desc" <?php if((($_GET['sort']??'desc')==='desc')) echo 'selected';?>>Newest</option>
					<option value="asc" <?php if((($_GET['sort']??'')==='asc')) echo 'selected';?>>Oldest</option>
				</select>
			</label>
			<div class="modal-actions">
				<button type="button" class="ghost" onclick="closeContactFilterModal();">Cancel</button>
				<button type="submit">Apply Filters</button>
			</div>
		</form>
	</div>
</div>
<?php
$contactWhere = "1=1";
$contactHasFilter = false;
if ((isset($_GET['section']) && $_GET['section']==='contactData')) {
	if (!empty($_GET['q'])) { $q = $conn->real_escape_string($_GET['q']); $contactWhere .= " AND (first_name LIKE '%$q%' OR last_name LIKE '%$q%' OR email LIKE '%$q%' OR subject LIKE '%$q%')"; $contactHasFilter = true; }
	if (!empty($_GET['from'])) { $from = $conn->real_escape_string($_GET['from']); $contactWhere .= " AND DATE(created_at) >= '$from'"; $contactHasFilter = true; }
	if (!empty($_GET['to'])) { $to = $conn->real_escape_string($_GET['to']); $contactWhere .= " AND DATE(created_at) <= '$to'"; $contactHasFilter = true; }
	$contactSort = (isset($_GET['sort']) && $_GET['sort']==='asc') ? 'ASC' : 'DESC';
} else { $contactSort = 'DESC'; }
?>
<div class="table-wrap">
    <table>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
    <th>Submitted</th>
        </tr>
        <?php
$contactSql = "
            SELECT first_name, last_name, email, subject, message, created_at
            FROM contacts
    WHERE $contactWhere
    ORDER BY created_at $contactSort
";
$contactResult = $conn->query($contactSql);
if ($contactResult && $contactResult->num_rows > 0) {
            while ($row = $contactResult->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['first_name']}</td>
                        <td>{$row['last_name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['subject']}</td>
                        <td>{$row['message']}</td>
                        <td>{$row['created_at']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No contact form submissions found</td></tr>";
        }
        ?>
    </table>
</div>
</div>

				<!-- Card Applications Section -->
<div id="cardApplications" class="section">
<h2 style="margin:0 0 8px 0;">Card Applications</h2>
<form class="filter" method="GET">
	<input type="hidden" name="section" value="cardApplications">
	<input type="text" name="app_name" placeholder="Search by Name" value="<?php echo isset($_GET['section'])&&$_GET['section']==='cardApplications' ? htmlspecialchars($_GET['app_name']??'') : '';?>">
	<a href="#" onclick="openCAFilterModal(); return false;">Filters</a>
	<button type="submit">Search</button>
	<a href="admin.php" style="text-decoration:none;"><button type="button" class="ghost">Reset</button></a>
</form>
<div id="caFilterModal" class="modal-overlay" onclick="if(event.target===this) closeCAFilterModal();">
	<div class="modal-content">
		<h3>Card Applications Filters</h3>
		<form method="GET">
			<input type="hidden" name="section" value="cardApplications">
			<input type="hidden" name="app_name" value="<?php echo isset($_GET['app_name'])?htmlspecialchars($_GET['app_name']):''; ?>">
			<label>Application ID
				<input type="text" name="app_id" placeholder="Application ID" value="<?php echo isset($_GET['app_id'])?htmlspecialchars($_GET['app_id']):''; ?>">
			</label>
			<label>Card Type
				<select name="card_type">
					<?php $ct = $_GET['card_type']??''; ?>
					<option value="" <?php if($ct==='') echo 'selected';?>>Any</option>
					<option value="debit" <?php if($ct==='debit') echo 'selected';?>>Debit</option>
					<option value="credit" <?php if($ct==='credit') echo 'selected';?>>Credit</option>
					<option value="prepaid" <?php if($ct==='prepaid') echo 'selected';?>>Prepaid</option>
				</select>
			</label>
			<label>Status
				<select name="status">
					<?php $stSel = $_GET['status']??''; ?>
					<option value="" <?php if($stSel==='') echo 'selected';?>>Any</option>
					<option value="received" <?php if($stSel==='received') echo 'selected';?>>received</option>
					<option value="under_review" <?php if($stSel==='under_review') echo 'selected';?>>under_review</option>
					<option value="approved" <?php if($stSel==='approved') echo 'selected';?>>approved</option>
					<option value="rejected" <?php if($stSel==='rejected') echo 'selected';?>>rejected</option>
				</select>
			</label>
			<label>From <input type="date" name="from" value="<?php echo isset($_GET['from'])?htmlspecialchars($_GET['from']):''; ?>"></label>
			<label>To <input type="date" name="to" value="<?php echo isset($_GET['to'])?htmlspecialchars($_GET['to']):''; ?>"></label>
			<label>Sort
				<select name="sort">
					<option value="desc" <?php if((($_GET['sort']??'desc')==='desc')) echo 'selected';?>>Newest</option>
					<option value="asc" <?php if((($_GET['sort']??'')==='asc')) echo 'selected';?>>Oldest</option>
				</select>
			</label>
			<label><input type="checkbox" name="show_counts" value="1" <?php if((($_GET['show_counts']??'')==='1')) echo 'checked';?>> Show daily counts</label>
			<div class="modal-actions">
				<button type="button" class="ghost" onclick="closeCAFilterModal();">Cancel</button>
				<button type="submit">Apply Filters</button>
			</div>
		</form>
	</div>
</div>
<?php
$where = "1=1";
$isCA = (($_GET['section']??'')==='cardApplications');
$caHasFilter = false;
if ($isCA) {
	if (!empty($_GET['app_name'])) { $q = $conn->real_escape_string($_GET['app_name']); $where .= " AND full_name LIKE '%$q%'"; $caHasFilter = true; }
	if (!empty($_GET['app_id'])) { $idq = $conn->real_escape_string($_GET['app_id']); $where .= " AND application_id LIKE '%$idq%'"; $caHasFilter = true; }
	if (!empty($_GET['card_type'])) { $ctVal = $conn->real_escape_string($_GET['card_type']); $where .= " AND preferred_card = '$ctVal'"; $caHasFilter = true; }
	if (!empty($_GET['status'])) { $s = $_GET['status']; if (in_array($s, ['received','under_review','approved','rejected'], true)) { $where .= " AND status = '".$conn->real_escape_string($s)."'"; $caHasFilter = true; } }
	if (!empty($_GET['from'])) { $from = $conn->real_escape_string($_GET['from']); $where .= " AND DATE(created_at) >= '$from'"; $caHasFilter = true; }
	if (!empty($_GET['to'])) { $to = $conn->real_escape_string($_GET['to']); $where .= " AND DATE(created_at) <= '$to'"; $caHasFilter = true; }
	$sort = (isset($_GET['sort']) && $_GET['sort']==='asc') ? 'ASC' : 'DESC';
} else { $sort = 'DESC'; }
?>
<div class="table-wrap">
<table>
<tr>
    <th>Application ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Preferred Card</th>
    <th>Status</th>
    <th>Submitted</th>
    <th>Actions</th>
</tr>
<?php
$apps = $conn->query("SELECT id, application_id, full_name, email, phone, preferred_card, status, created_at FROM card_applications WHERE $where ORDER BY created_at $sort");
if ($apps && $apps->num_rows > 0) {
    while ($row = $apps->fetch_assoc()) {
        $id = (int)$row['id'];
        $appId = htmlspecialchars($row['application_id']);
        $name = htmlspecialchars($row['full_name']);
        $email = htmlspecialchars($row['email']);
        $phone = htmlspecialchars($row['phone']);
        $pref = htmlspecialchars($row['preferred_card']);
        $status = htmlspecialchars($row['status']);
        $created = htmlspecialchars($row['created_at']);
        echo "<tr>
                <td>{$appId}</td>
                <td>{$name}</td>
                <td>{$email}</td>
                <td>{$phone}</td>
                <td>{$pref}</td>
                <td>
                    <form method='POST' action='admin_update_card_status.php' style='display:inline'>
                        <input type='hidden' name='id' value='{$id}'>
                        <select name='status'>
                            <option value='received'".($status==='received' ? ' selected' : '').">received</option>
                            <option value='under_review'".($status==='under_review' ? ' selected' : '').">under_review</option>
                            <option value='approved'".($status==='approved' ? ' selected' : '').">approved</option>
                            <option value='rejected'".($status==='rejected' ? ' selected' : '').">rejected</option>
                        </select>
                        <button type='submit'>Update</button>
                    </form>
                </td>
                <td>{$created}</td>
                <td><a href='admin_card_application_view.php?id={$id}'>View</a></td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='8'>No card applications found</td></tr>";
}
?>
</table>
</div>
<?php if ($isCA && (($_GET['show_counts']??'')==='1')): ?>
	<?php
	$counts = $conn->query("SELECT DATE(created_at) day, COUNT(*) total FROM card_applications WHERE $where GROUP BY day ORDER BY day DESC");
	?>
	<div class="summary" style="margin-top:12px;">
		<h3 style="margin:0 0 8px 0;">Daily Counts</h3>
							<div class="table-wrap">
						<table>
							<tr><th>Date</th><th>Total</th></tr>
							<?php if ($counts && $counts->num_rows>0) { while($r=$counts->fetch_assoc()) { echo '<tr><td>'.htmlspecialchars($r['day']).'</td><td>'.htmlspecialchars($r['total']).'</td></tr>'; } } else { echo '<tr><td colspan="2">No data</td></tr>'; } ?>
						</table>
					</div>
				</div>
			<?php endif; ?>
		</div>

				<!-- Loan Applications Section -->
			<div id="loanApplications" class="section" style="display:none;">
				<h2 style="margin:0 0 8px 0;">Loan Applications</h2>
				<form class="filter" method="GET">
					<input type="hidden" name="section" value="loanApplications">
					<input type="text" name="loan_name" placeholder="Search by Name" value="<?php echo isset($_GET['section'])&&$_GET['section']==='loanApplications' ? htmlspecialchars($_GET['loan_name']??'') : '';?>">
					<a href="#" onclick="openLoanFilterModal(); return false;">Filters</a>
					<button type="submit">Search</button>
					<a href="admin.php" style="text-decoration:none;"><button type="button" class="ghost">Reset</button></a>
				</form>
				<div id="loanFilterModal" class="modal-overlay" onclick="if(event.target===this) closeLoanFilterModal();">
					<div class="modal-content">
						<h3>Loan Applications Filters</h3>
						<form method="GET">
							<input type="hidden" name="section" value="loanApplications">
							<input type="hidden" name="loan_name" value="<?php echo isset($_GET['loan_name'])?htmlspecialchars($_GET['loan_name']):''; ?>">
							<label>Application ID
								<input type="text" name="loan_id" placeholder="Application ID" value="<?php echo isset($_GET['loan_id'])?htmlspecialchars($_GET['loan_id']):''; ?>">
							</label>
							<label>Product
								<select name="product_type">
									<?php $pt = $_GET['product_type']??''; ?>
									<option value="" <?php if($pt==='') echo 'selected';?>>Any</option>
									<option value="personal" <?php if($pt==='personal') echo 'selected';?>>Personal</option>
									<option value="home" <?php if($pt==='home') echo 'selected';?>>Home</option>
									<option value="auto" <?php if($pt==='auto') echo 'selected';?>>Auto</option>
									<option value="business" <?php if($pt==='business') echo 'selected';?>>Business</option>
									<option value="education" <?php if($pt==='education') echo 'selected';?>>Education</option>
								</select>
							</label>
							<label>Status
								<select name="status">
									<?php $ls = $_GET['status']??''; ?>
									<option value="" <?php if($ls==='') echo 'selected';?>>Any</option>
									<option value="received" <?php if($ls==='received') echo 'selected';?>>received</option>
									<option value="under_review" <?php if($ls==='under_review') echo 'selected';?>>under_review</option>
									<option value="docs_needed" <?php if($ls==='docs_needed') echo 'selected';?>>docs_needed</option>
									<option value="approved" <?php if($ls==='approved') echo 'selected';?>>approved</option>
									<option value="rejected" <?php if($ls==='rejected') echo 'selected';?>>rejected</option>
								</select>
							</label>
							<label>From <input type="date" name="from" value="<?php echo isset($_GET['from'])?htmlspecialchars($_GET['from']):''; ?>"></label>
							<label>To <input type="date" name="to" value="<?php echo isset($_GET['to'])?htmlspecialchars($_GET['to']):''; ?>"></label>
							<label>Sort
								<select name="sort">
									<option value="desc" <?php if((($_GET['sort']??'desc')==='desc')) echo 'selected';?>>Newest</option>
									<option value="asc" <?php if((($_GET['sort']??'')==='asc')) echo 'selected';?>>Oldest</option>
								</select>
							</label>
							<div class="modal-actions">
								<button type="button" class="ghost" onclick="closeLoanFilterModal();">Cancel</button>
								<button type="submit">Apply Filters</button>
							</div>
						</form>
					</div>
				</div>
					<?php
					// Build loan filters and sorting
					$loanFilters = [];
					if (!empty($_GET['loan_name'])) { $q = $conn->real_escape_string($_GET['loan_name']); $loanFilters[] = "full_name LIKE '%$q%'"; }
					if (!empty($_GET['loan_id'])) { $qid = $conn->real_escape_string($_GET['loan_id']); $loanFilters[] = "application_id LIKE '%$qid%'"; }
					if (!empty($_GET['product_type'])) { $pt = $conn->real_escape_string($_GET['product_type']); $loanFilters[] = "product_type = '$pt'"; }
					if (!empty($_GET['status']) && in_array($_GET['status'], ['received','under_review','docs_needed','approved','rejected'], true)) { $qs = $conn->real_escape_string($_GET['status']); $loanFilters[] = "status = '$qs'"; }
					if (!empty($_GET['from'])) { $qf = $conn->real_escape_string($_GET['from']); $loanFilters[] = "DATE(created_at) >= '$qf'"; }
					if (!empty($_GET['to'])) { $qt = $conn->real_escape_string($_GET['to']); $loanFilters[] = "DATE(created_at) <= '$qt'"; }
					$loanWhere = count($loanFilters) ? implode(' AND ', $loanFilters) : '1=1';
					$loanSort = (isset($_GET['sort']) && $_GET['sort']==='asc') ? 'ASC' : 'DESC';
					?>
					<div class="table-wrap">
						<table>
							<tr>
								<th>Application ID</th>
								<th>Name</th>
								<th>Product</th>
								<th>Amount</th>
								<th>Tenure</th>
								<th>Status</th>
								<th>Submitted</th>
								<th>Actions</th>
							</tr>
							<?php
							$loanSql = "SELECT id, application_id, full_name, product_type, amount_requested, tenure_months, status, created_at FROM loan_applications WHERE $loanWhere ORDER BY created_at $loanSort";
							$loans = $conn->query($loanSql);
							if ($loans === false) {
								$err = htmlspecialchars($conn->error);
								echo "<tr><td colspan='8'>Query error: {$err}</td></tr>";
							} elseif ($loans->num_rows>0) {
								while($row=$loans->fetch_assoc()){
									$id = (int)$row['id'];
									$appId = htmlspecialchars($row['application_id'] ?? '');
									$name = htmlspecialchars($row['full_name'] ?? '');
									$product = htmlspecialchars($row['product_type'] ?? '');
									$amount = htmlspecialchars($row['amount_requested'] ?? '');
									$tenure = htmlspecialchars($row['tenure_months'] ?? '');
									$status = htmlspecialchars($row['status'] ?? '');
									$created = htmlspecialchars($row['created_at'] ?? '');
									echo "<tr>
										<td>{$appId}</td>
										<td>{$name}</td>
										<td>{$product}</td>
										<td>{$amount}</td>
										<td>{$tenure} months</td>
										<td>
											<form method='POST' action='admin_update_loan_status.php' style='display:inline'>
												<input type='hidden' name='id' value='{$id}'>
												<select name='status'>
													<option value='received'".($status==='received'?' selected':'').">received</option>
													<option value='under_review'".($status==='under_review'?' selected':'').">under_review</option>
													<option value='docs_needed'".($status==='docs_needed'?' selected':'').">docs_needed</option>
													<option value='approved'".($status==='approved'?' selected':'').">approved</option>
													<option value='rejected'".($status==='rejected'?' selected':'').">rejected</option>
												</select>
												<button type='submit'>Update</button>
											</form>
										</td>
										<td>{$created}</td>
										<td><a href='admin_loan_application_view.php?id={$id}'>View</a></td>
									</tr>";
								}
							} else {
								echo "<tr><td colspan='8'>No loan applications found</td></tr>";
							}
							?>
						</table>
					</div>
				</div>
<div id="accountApplications" class="section" style="display:none;">
    <h2 style="margin:0 0 8px 0;">Account Applications</h2>
    <form class="filter" method="GET">
        <input type="hidden" name="section" value="accountApplications">
        <input type="text" name="acc_name" placeholder="Search by Name" 
               value="<?php echo isset($_GET['section'])&&$_GET['section']==='accountApplications' ? htmlspecialchars($_GET['acc_name']??'') : '';?>">
        <a href="#" onclick="openAccFilterModal(); return false;">Filters</a>
        <button type="submit">Search</button>
        <a href="admin.php" style="text-decoration:none;"><button type="button" class="ghost">Reset</button></a>
    </form>

    <!-- Account Filter Modal -->
    <div id="accFilterModal" class="modal-overlay" onclick="if(event.target===this) closeAccFilterModal();">
        <div class="modal-content">
            <h3>Account Applications Filters</h3>
            <form method="GET">
                <input type="hidden" name="section" value="accountApplications">
                <input type="hidden" name="acc_name" value="<?php echo isset($_GET['acc_name'])?htmlspecialchars($_GET['acc_name']):''; ?>">

                <label>Application ID
                    <input type="text" name="acc_id" placeholder="Application ID" 
                           value="<?php echo isset($_GET['acc_id'])?htmlspecialchars($_GET['acc_id']):''; ?>">
                </label>
                <label>Email
                    <input type="text" name="acc_email" placeholder="Email" 
                           value="<?php echo isset($_GET['acc_email'])?htmlspecialchars($_GET['acc_email']):''; ?>">
                </label>
                <label>Phone
                    <input type="text" name="acc_phone" placeholder="Phone" 
                           value="<?php echo isset($_GET['acc_phone'])?htmlspecialchars($_GET['acc_phone']):''; ?>">
                </label>
                <label>Account Type
                    <select name="account_type">
                        <?php $atype = $_GET['account_type']??''; ?>
                        <option value="" <?php if($atype==='') echo 'selected';?>>Any</option>
                        <option value="savings" <?php if($atype==='savings') echo 'selected';?>>Savings</option>
                        <option value="checking" <?php if($atype==='checking') echo 'selected';?>>Checking</option>
                        <option value="business" <?php if($atype==='business') echo 'selected';?>>Business</option>
                    </select>
                </label>
                <label>Status
                    <select name="status">
                        <?php $as = $_GET['status']??''; ?>
                        <option value="" <?php if($as==='') echo 'selected';?>>Any</option>
                        <option value="received" <?php if($as==='received') echo 'selected';?>>received</option>
                        <option value="under_review" <?php if($as==='under_review') echo 'selected';?>>under_review</option>
                        <option value="docs_needed" <?php if($as==='docs_needed') echo 'selected';?>>docs_needed</option>
                        <option value="approved" <?php if($as==='approved') echo 'selected';?>>approved</option>
                        <option value="rejected" <?php if($as==='rejected') echo 'selected';?>>rejected</option>
                    </select>
                </label>
                <label>From <input type="date" name="from" value="<?php echo isset($_GET['from'])?htmlspecialchars($_GET['from']):''; ?>"></label>
                <label>To <input type="date" name="to" value="<?php echo isset($_GET['to'])?htmlspecialchars($_GET['to']):''; ?>"></label>
                <label>Sort
                    <select name="sort">
                        <option value="desc" <?php if((($_GET['sort']??'desc')==='desc')) echo 'selected';?>>Newest</option>
                        <option value="asc" <?php if((($_GET['sort']??'')==='asc')) echo 'selected';?>>Oldest</option>
                    </select>
                </label>
                <div class="modal-actions">
                    <button type="button" class="ghost" onclick="closeAccFilterModal();">Cancel</button>
                    <button type="submit">Apply Filters</button>
                </div>
            </form>
        </div>
    </div>

    <?php
    // Build WHERE clause for account filters
    $accWhere = "1=1";
    $isAcc = (($_GET['section']??'')==='accountApplications');
    if ($isAcc) {
        if (!empty($_GET['acc_name'])) { $q = $conn->real_escape_string($_GET['acc_name']); $accWhere .= " AND full_name LIKE '%$q%'"; }
        if (!empty($_GET['acc_id'])) { $qid = $conn->real_escape_string($_GET['acc_id']); $accWhere .= " AND application_id LIKE '%$qid%'"; }
        if (!empty($_GET['acc_email'])) { $qe = $conn->real_escape_string($_GET['acc_email']); $accWhere .= " AND email LIKE '%$qe%'"; }
        if (!empty($_GET['acc_phone'])) { $qp = $conn->real_escape_string($_GET['acc_phone']); $accWhere .= " AND phone LIKE '%$qp%'"; }
        if (!empty($_GET['account_type'])) { $atVal = $conn->real_escape_string($_GET['account_type']); $accWhere .= " AND account_type = '$atVal'"; }
        if (!empty($_GET['status']) && in_array($_GET['status'], ['received','under_review','docs_needed','approved','rejected'], true)) { 
            $qs = $conn->real_escape_string($_GET['status']); 
            $accWhere .= " AND status = '$qs'"; 
        }
        if (!empty($_GET['from'])) { $qf = $conn->real_escape_string($_GET['from']); $accWhere .= " AND DATE(created_at) >= '$qf'"; }
        if (!empty($_GET['to'])) { $qt = $conn->real_escape_string($_GET['to']); $accWhere .= " AND DATE(created_at) <= '$qt'"; }
        $accSort = (isset($_GET['sort']) && $_GET['sort']==='asc') ? 'ASC' : 'DESC';
    } else { $accSort = 'DESC'; }
    ?>

    <div class="table-wrap">
        <table>
            <tr>
                <th>Application ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Account Type</th>
                <th>Status</th>
                <th>Submitted</th>
                <th>Actions</th>
            </tr>
            <?php
            $accSql = "SELECT id, application_id, full_name, email, phone, account_type, status, created_at 
                       FROM account_applications WHERE $accWhere ORDER BY created_at $accSort";
            $accRes = $conn->query($accSql);
            if ($accRes && $accRes->num_rows > 0) {
                while ($row = $accRes->fetch_assoc()) {
                    $id = (int)$row['id'];
                    $appId = htmlspecialchars($row['application_id']);
                    $name = htmlspecialchars($row['full_name']);
                    $email = htmlspecialchars($row['email']);
                    $phone = htmlspecialchars($row['phone']);
                    $atype = htmlspecialchars($row['account_type']);
                    $status = htmlspecialchars($row['status']);
                    $created = htmlspecialchars($row['created_at']);
                    echo "<tr>
                        <td>{$appId}</td>
                        <td>{$name}</td>
                        <td>{$email}</td>
                        <td>{$phone}</td>
                        <td>{$atype}</td>
                        <td>
                            <form method='POST' action='admin_update_account_status.php' style='display:inline'>
                                <input type='hidden' name='id' value='{$id}'>
                                <select name='status'>
                                    <option value='received'".($status==='received'?' selected':'').">received</option>
                                    <option value='under_review'".($status==='under_review'?' selected':'').">under_review</option>
                                    <option value='docs_needed'".($status==='docs_needed'?' selected':'').">docs_needed</option>
                                    <option value='approved'".($status==='approved'?' selected':'').">approved</option>
                                    <option value='rejected'".($status==='rejected'?' selected':'').">rejected</option>
                                </select>
                                <button type='submit'>Update</button>
                            </form>
                        </td>
                        <td>{$created}</td>
                        <td><a href='admin_account_application_view.php?id={$id}'>View</a></td>
                    </tr>";
                }
            } else {
                echo '<tr><td colspan="8">No account applications found</td></tr>';
            }
            ?>
        </table>
    </div>
</div>


<script>
function setActive(btn){ 
	document.querySelectorAll('.nav-list button').forEach(b=>b.classList.remove('active')); 
	if(btn){ btn.classList.add('active'); } 
}
function showSection(id) { 
	console.log('Showing section:', id);
	document.querySelectorAll('.section').forEach(s => { 
		s.style.display = 'none'; // Hide all sections first
		console.log('Hiding section:', s.id);
	}); 
	var el = document.getElementById(id); 
	if (el) { 
		el.style.display = 'block'; 
		console.log('Section displayed:', id);
	} else {
		console.log('Section not found:', id);
	}
}
function showDefault(){ 
	console.log('Showing default section');
	
	// Show all sections or create a default dashboard view
	document.querySelectorAll('.section').forEach(s => { 
		s.style.display = 'block'; 
		console.log('Showing section:', s.id);
	}); 
	
	// Clear URL parameters
	if (location.search || location.hash) { 
		history.replaceState(null, '', 'admin.php'); 
	} 
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
	console.log('DOM loaded, initializing sections');
	
	// Check if there's a specific section in URL
	var urlParams = new URLSearchParams(window.location.search);
	var section = urlParams.get('section');
	
	if (section) {
		// Show the specific section from URL
		showSection(section);
		// Set active nav based on section
		var navMap = {
			'cardApplications': 'nav-cards',
			'accountApplications': 'nav-accounts',
			'loanApplications': 'nav-loans',
			'loginData': 'nav-login',
			'registrationData': 'nav-reg',
			'contactData': 'nav-contact'
		};
		if (navMap[section]) {
			setActive(document.getElementById(navMap[section]));
		}
	} else {
		// Default to default section (show all sections)
		showDefault();
		setActive(document.getElementById('nav-default'));
	}
	
	console.log('Page initialized');
});

function openCAFilterModal(){ var m=document.getElementById('caFilterModal'); if(m){ m.style.display='flex'; } }
function closeCAFilterModal(){ var m=document.getElementById('caFilterModal'); if(m){ m.style.display='none'; } }
function openLoginFilterModal(){ var m=document.getElementById('loginFilterModal'); if(m){ m.style.display='flex'; } }
function closeLoginFilterModal(){ var m=document.getElementById('loginFilterModal'); if(m){ m.style.display='none'; } }
function openRegFilterModal(){ var m=document.getElementById('regFilterModal'); if(m){ m.style.display='flex'; } }
function closeRegFilterModal(){ var m=document.getElementById('regFilterModal'); if(m){ m.style.display='none'; } }
function openContactFilterModal(){ var m=document.getElementById('contactFilterModal'); if(m){ m.style.display='flex'; } }
function closeContactFilterModal(){ var m=document.getElementById('contactFilterModal'); if(m){ m.style.display='none'; } }
function openAccFilterModal(){ var m=document.getElementById('accFilterModal'); if(m){ m.style.display='flex'; } }
function closeAccFilterModal(){ var m=document.getElementById('accFilterModal'); if(m){ m.style.display='none'; } }
function openLoanFilterModal(){ var m=document.getElementById('loanFilterModal'); if(m){ m.style.display='flex'; } }
function closeLoanFilterModal(){ var m=document.getElementById('loanFilterModal'); if(m){ m.style.display='none'; } }

function showAccountTableView() {
	// Update URL without page reload
	var url = new URL(window.location);
	url.searchParams.set('view', 'table');
	window.history.pushState({}, '', url);
	
	// Reload the page to show table view
	window.location.reload();
}

function showAccountCardsView() {
	// Update URL without page reload
	var url = new URL(window.location);
	url.searchParams.set('view', 'cards');
	window.history.pushState({}, '', url);
	
	// Reload the page to show cards view
	window.location.reload();
}

function changeTimePeriod(period) {
	// Update active button
	document.querySelectorAll('.time-btn').forEach(btn => btn.classList.remove('active'));
	event.target.classList.add('active');
	
	// Fetch data for selected period
	fetchPeriodData(period);
}

function fetchPeriodData(period) {
	// Show loading state
	document.getElementById('accCount').textContent = '...';
	document.getElementById('cardCount').textContent = '...';
	document.getElementById('loginCount').textContent = '...';
	document.getElementById('regCount').textContent = '...';
	
	// Fetch data using AJAX
	fetch('admin_get_period_stats.php?period=' + period)
		.then(response => response.json())
		.then(data => {
			// Update counts
			document.getElementById('accCount').textContent = data.account || 0;
			document.getElementById('cardCount').textContent = data.card || 0;
			document.getElementById('loginCount').textContent = data.login || 0;
			document.getElementById('regCount').textContent = data.registration || 0;
			
			// Update period labels
			const periodLabels = {
				'today': 'Today',
				'week': 'This Week',
				'month': 'This Month',
				'year': 'This Year'
			};
			
			document.getElementById('accPeriod').textContent = periodLabels[period];
			document.getElementById('cardPeriod').textContent = periodLabels[period];
			document.getElementById('loginPeriod').textContent = periodLabels[period];
			document.getElementById('regPeriod').textContent = periodLabels[period];
		})
		.catch(error => {
			console.error('Error fetching period data:', error);
			// Reset to total counts on error
			location.reload();
		});
}
</script>

</body>
</html>
