<?php 
include '../partials/header.php';
include '../config/config.php'; 
?>
<body class="apply-body">
<main class="apply-main">

    <!-- Hero Section -->
    <section class="apply-hero">
        <div class="apply-hero-content">
            <h1 class="apply-hero-title">Apply for Support</h1>
            <p class="apply-hero-subtitle">Complete the form below to apply for scholarships, financial aid, and educational resources</p>
        </div>
    </section>

    <!-- Application Form -->
    <section class="apply-section apply-form-section">
        <div class="apply-container">
            <div class="apply-form-container">
                <h2 class="apply-section-title">Application Form</h2>
                <form class="apply-form" action="apply-query.php" method="post" enctype="multipart/form-data" id="applicationForm">

                    <!-- Personal Information -->
                    <div class="apply-form-group">
                        <h3 style="color: var(--primary-color); margin-bottom: 20px;">Personal Information</h3>
                        <div class="apply-form-row">
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">First Name</label>
                                <input type="text" name="firstName" class="apply-form-input" required>
                            </div>
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">Last Name</label>
                                <input type="text" name="lastName" class="apply-form-input" required>
                            </div>
                        </div>
                        <div class="apply-form-row">
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">Email Address</label>
                                <input type="email" name="email" class="apply-form-input" required>
                            </div>
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">Phone Number</label>
                                <input type="tel" name="phone" class="apply-form-input" required>
                            </div>
                        </div>
                        <div class="apply-form-row">
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">CINC Number</label>
                                <input type="text" name="cinc" class="apply-form-input" required>
                            </div>
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">Date of Birth</label>
                                <input type="date" name="dob" class="apply-form-input" required>
                            </div>
                        </div>
                        <div class="apply-form-row">
                            <div class="apply-form-group">
                                <label class="apply-form-label">Gender</label>
                                <select name="gender" class="apply-form-select">
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                    <option value="prefer-not-to-say">Prefer not to say</option>
                                </select>
                            </div>
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">Nationality</label>
                                <input type="text" name="nationality" class="apply-form-input" required>
                            </div>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="apply-form-group">
                        <h3 style="color: var(--primary-color); margin-bottom: 20px;">Address Information</h3>
                        <div class="apply-form-group">
                            <label class="apply-form-label apply-form-required">Street Address</label>
                            <input type="text" name="address" class="apply-form-input" required>
                        </div>
                        <div class="apply-form-row">
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">City</label>
                                <input type="text" name="city" class="apply-form-input" required>
                            </div>
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">State/Province</label>
                                <input type="text" name="state" class="apply-form-input" required>
                            </div>
                        </div>
                        <div class="apply-form-row">
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">ZIP/Postal Code</label>
                                <input type="text" name="zipCode" class="apply-form-input" required>
                            </div>
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">Country</label>
                                <input type="text" name="country" class="apply-form-input" required>
                            </div>
                        </div>
                    </div>

                    <!-- Education -->
                    <div class="apply-form-group">
                        <h3 style="color: var(--primary-color); margin-bottom: 20px;">Educational Background</h3>
                        <div class="apply-form-row">
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">Highest Education Level</label>
                                <select name="educationLevel" class="apply-form-select" required>
                                    <option value="">Select Education Level</option>
                                    <option value="high-school">High School</option>
                                    <option value="associate">Associate Degree</option>
                                    <option value="bachelor">Bachelor's Degree</option>
                                    <option value="master">Master's Degree</option>
                                    <option value="doctorate">Doctorate</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="apply-form-group">
                                <label class="apply-form-label">Current/Previous Institution</label>
                                <input type="text" name="institution" class="apply-form-input">
                            </div>
                        </div>
                        <div class="apply-form-group">
                            <label class="apply-form-label">Field of Study</label>
                            <input type="text" name="fieldOfStudy" class="apply-form-input">
                        </div>
                    </div>

                    <!-- Program -->
                    <div class="apply-form-group">
                        <h3 style="color: var(--primary-color); margin-bottom: 20px;">Program Selection</h3>
                        <div class="apply-form-group">
                            <label class="apply-form-label apply-form-required">Select Program</label>
                            <select name="program_id" class="apply-form-select" required>
                                <option value="">Select a Program</option>
                                <?php
                                    $programs = mysqli_query($conn, "SELECT id, name FROM programs ORDER BY name ASC");
                                    while ($r = mysqli_fetch_assoc($programs)) {
                                        echo '<option value="'.$r['id'].'">'.$r['name'].'</option>';
                                    }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Financial -->
                    <div class="apply-form-group">
                        <h3 style="color: var(--primary-color); margin-bottom: 20px;">Financial Information</h3>
                        <div class="apply-form-row">
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">Annual Household Income</label>
                                <input type="text" name="annualIncome" class="apply-form-input" required>
                            </div>
                            <div class="apply-form-group">
                                <label class="apply-form-label apply-form-required">Household Size</label>
                                <input type="number" name="householdSize" class="apply-form-input" min="1" required>
                            </div>
                        </div>
                        <div class="apply-form-group">
                            <label class="apply-form-label apply-form-required">Describe Your Financial Need</label>
                            <textarea name="financialNeed" class="apply-form-textarea" required></textarea>
                        </div>
                    </div>

                    <!-- Documents -->
                    <div class="apply-form-group">
                        <h3 style="color: var(--primary-color); margin-bottom: 20px;">Supporting Documents</h3>
                        <?php
                        $files = [
                            'idDocument' => 'Upload Identification Document (CINC)',
                            'incomeProof' => 'Upload Income Proof',
                            'academicRecords' => 'Upload Academic Records (Optional)'
                        ];
                        foreach ($files as $id => $label) {
                            echo "
                            <div class='apply-form-file mb-3'>
                                <label for='$id' class='apply-form-file-label'>
                                    <span class='material-icons'>cloud_upload</span> $label
                                </label>
                                <input type='file' id='$id' name='$id' accept='.pdf,.jpg,.jpeg,.png'>
                                <span class='file-selected-name'></span>
                            </div>";
                        }
                        ?>
                    </div>

                    <!-- Additional Info -->
                    <div class="apply-form-group">
                        <h3 style="color: var(--primary-color); margin-bottom: 20px;">Additional Information</h3>
                        <textarea name="additionalInfo" class="apply-form-textarea" placeholder="Tell us about your circumstances..."></textarea>
                    </div>

                    <!-- Submit -->
                    <div class="apply-form-actions">
                        <button type="submit" class="apply-button apply-button-primary">Submit Application</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Show file names beside inputs
    $('input[type="file"]').on('change', function() {
        const fileName = this.files[0] ? this.files[0].name : '';
        $(this).siblings('.file-selected-name').text(fileName);
    });
});
</script>

<?php include '../partials/footer.php'; ?>
