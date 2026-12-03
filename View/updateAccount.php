<?php
function postValue(string $key, string $default = ''): string
{
    $value = $_POST[$key] ?? $default;
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$role = $_POST['user-access'] ?? 'student';
$role = in_array($role, ['student', 'staff'], true) ? $role : 'student';

$studyLevel = $_POST['studyLevel'] ?? 'elementary';
$validLevels = ['elementary', 'junior-high', 'senior-high', 'college'];
$studyLevel = in_array($studyLevel, $validLevels, true) ? $studyLevel : 'elementary';

$accountID = postValue('accountID');
$firstName = postValue('firstName');
$lastName = postValue('lastName');
$email = postValue('email');
$contact = postValue('contact');
$programStrand = postValue('programStrand');
$yearLevel = postValue('yearLevel');
$section = postValue('section');

$facultyID = postValue('facultyID') ?? '';
$memberID = postValue('memberID') ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Account</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="libraryAdd.css">
</head>

<body>
<div class="container">
    <form action="../Controller/updateMember.php" method="POST">
        <button class="btn" type="button" aria-label="Close">
            <?php 
                session_start();

                if ($_SESSION['accountType'] == "Admin") {
                    echo '<a href="../View/superAdmin.php" aria-label="Return to super admin page">
                            <i class="bi bi-x-lg"></i>
                        </a>';
                } else {
                    echo '<a href="../View/facultyDash.php" aria-label="Return to staff page">
                            <i class="bi bi-x-lg"></i>
                        </a>';
                } ?>
        </button>

        <div class="header">
            <img src="../View/SPIST_logo.jpg" alt="SPIST logo">
            <h6 class="me-6">Southern Philippines Institute <br>of Science and Technology</h6>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="card-title">
                    <div class="icon-box">
                        <i class="bi bi-pencil-square me-4"></i>
                        <h4>Update Member Account</h4>
                    </div>
                </div>

                <input type="hidden" name="memberID" value="<?= $memberID ?>">
                <input type="hidden" name="facultyID" value="<?= $facultyID ?>">

                <div class="form-field fieldset" style="margin-bottom: 1.5rem;">
                    <h6>Select role <span class="req">*</span></h6>
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                        <label>
                            <input type="radio" name="user-access" value="student"
                                <?= $role === 'student' ? 'checked' : '' ?> disabled>
                            Student
                        </label>
                        <label>
                            <input type="radio" name="user-access" value="staff"
                                <?= $role === 'staff' ? 'checked' : '' ?> disabled>
                            Staff
                        </label>
                    </div>
                </div>

                <div id="studentFields">
                    <div class="form-field">
                        <label for="studyLevel" class="form-label">
                            School Level <span class="req">*</span>
                        </label>
                        <select name="studyLevel" id="studyLevel" class="form-select" required>
                            <option value="elementary" <?= $studyLevel === 'elementary' ? 'selected' : '' ?>>Elementary</option>
                            <option value="junior-high" <?= $studyLevel === 'junior-high' ? 'selected' : '' ?>>Junior High School</option>
                            <option value="senior-high" <?= $studyLevel === 'senior-high' ? 'selected' : '' ?>>Senior High School</option>
                            <option value="college" <?= $studyLevel === 'college' ? 'selected' : '' ?>>College</option>
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="firstNameStudent" class="form-label">Name <span class="req">*</span></label>
                        <div class="input-group mb-4">
                            <input type="text" name="firstName" id="firstNameStudent" class="form-control"
                                   placeholder="First Name" maxlength="50" autocomplete="given-name"
                                   value="<?= $firstName ?>" required>
                            <input type="text" name="lastName" id="lastNameStudent" class="form-control"
                                   placeholder="Last Name" maxlength="50" autocomplete="family-name"
                                   value="<?= $lastName ?>" required>
                        </div>
                    </div>

                    <div class="form-field">
                        <label class="form-label">
                            Program/Strand, Year Level, and Section <span class="req">*</span>
                        </label>
                        <div class="input-group mb-4">
                            <input type="text" name="programStrand" id="programStrand" class="form-control"
                                   placeholder="Strand" maxlength="100" value="<?= $programStrand ?>"
                                   style="flex: 1 1 0; min-width: 0;">
                            <input type="text" name="yearLevel" id="yearLevelStudent" class="form-control"
                                   placeholder="Year Level" maxlength="30" value="<?= $yearLevel ?>"
                                   required style="flex: 1 1 0; min-width: 0;">
                            <input type="text" name="section" id="sectionStudent" class="form-control"
                                   placeholder="Section" maxlength="50" value="<?= $section ?>"
                                   required style="flex: 1 1 0; min-width: 0;">
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="emailStudent" class="form-label">Email <span class="req">*</span></label>
                        <input type="email" name="email" id="emailStudent" class="form-control"
                               placeholder="example@spist.edu.ph" autocomplete="email"
                               value="<?= $email ?>" required>
                    </div>

                    <div class="form-field">
                        <label for="contactStudent" class="form-label">Contact Number <span class="req">*</span></label>
                        <input type="tel" name="contact" id="contactStudent" class="form-control"
                               placeholder="09123456789" autocomplete="tel"
                               value="<?= $contact ?>" required>
                    </div>

                    <div class="form-field">
                        <label for="studentId" class="form-label">Student ID <span class="req">*</span></label>
                        <input type="text" name="accountID_display" id="studentId" class="form-control"
                               value="<?= $accountID ?>">
                    </div>
                </div>

                <div id="staffFields" hidden>
                    <div class="form-field">
                        <label for="firstNameStaff" class="form-label">Name <span class="req">*</span></label>
                        <div class="input-group mb-4">
                            <input type="text" name="firstName" id="firstNameStaff" class="form-control"
                                   placeholder="First Name" maxlength="50" autocomplete="given-name"
                                   value="<?= $firstName ?>" disabled>
                            <input type="text" name="lastName" id="lastNameStaff" class="form-control"
                                   placeholder="Last Name" maxlength="50" autocomplete="family-name"
                                   value="<?= $lastName ?>" disabled>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="emailStaff" class="form-label">Email <span class="req">*</span></label>
                        <input type="email" name="email" id="emailStaff" class="form-control"
                               placeholder="example@spist.edu.ph" autocomplete="email"
                               value="<?= $email ?>" disabled>
                    </div>

                    <div class="form-field">
                        <label for="contactStaff" class="form-label">Contact Number <span class="req">*</span></label>
                        <input type="tel" name="contact" id="contactStaff" class="form-control"
                               placeholder="09123456789" autocomplete="tel"
                               value="<?= $contact ?>" disabled>
                    </div>
                </div>

                <div class="addBook">
                    <button class="btn btn-md" type="submit">
                        <i class="bi bi-save2 me-2"></i>Save Changes
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const roleInputs = document.querySelectorAll('input[name="user-access"]');
    const studyLevel = document.getElementById('studyLevel');
    const studentFields = document.getElementById('studentFields');
    const staffFields = document.getElementById('staffFields');
    const programStrandInput = document.getElementById('programStrand');

    function setFieldsEnabled(section, enabled) {
        section.querySelectorAll('input, select').forEach((field) => {
            if (field.id === 'studentId') return;

            field.disabled = !enabled;
            field.required = enabled && field.dataset.required === 'true';
        });
    }

    studentFields.querySelectorAll('input, select').forEach((field) => {
        field.dataset.required = field.required ? 'true' : 'false';
    });

    staffFields.querySelectorAll('input, select').forEach((field) => {
        field.dataset.required = 'true';
    });

    function updateProgramStrand() {
        const level = studyLevel.value;
        const needsProgramStrand = level === 'senior-high' || level === 'college';

        programStrandInput.hidden = !needsProgramStrand;
        programStrandInput.disabled = !needsProgramStrand;
        programStrandInput.required = needsProgramStrand;

        programStrandInput.placeholder = level === 'college' ? 'Program' : 'Strand';
    }

    function updateVisibleFields() {
        const selectedRole = document.querySelector('input[name="user-access"]:checked').value;
        const isStudent = selectedRole === 'student';

        studentFields.hidden = !isStudent;
        staffFields.hidden = isStudent;

        setFieldsEnabled(studentFields, isStudent);
        setFieldsEnabled(staffFields, !isStudent);

        updateProgramStrand();
    }

    roleInputs.forEach((input) => input.addEventListener('change', updateVisibleFields));
    studyLevel.addEventListener('change', updateProgramStrand);

    updateVisibleFields();
</script>
</body>
</html>
