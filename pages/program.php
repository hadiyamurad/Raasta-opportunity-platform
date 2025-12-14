<?php 
include '../partials/header.php'; 
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/signin.php");
    exit();
}
include '../config/config.php';
$categories_sql = "SELECT DISTINCT category FROM programs WHERE category IS NOT NULL AND category != ''";
$categories_result = $conn->query($categories_sql);
$categories = [];
if ($categories_result->num_rows > 0) {
    while($row = $categories_result->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}
$programs_sql = "SELECT * FROM programs WHERE request_status = 'approved'";
$programs_result = $conn->query($programs_sql);
$all_programs = [];
if ($programs_result->num_rows > 0) {
    while($row = $programs_result->fetch_assoc()) {
        $all_programs[] = $row;
    }
}
?>
    <!-- Simple Header -->
    <section class="pro-heros">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="rasta-hero-content">
                    <h1 class="rasta-hero-title">Our Programs</h1>
                    <p class="rasta-hero-subtitle">Discover opportunities to support your education, community, and more</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="hero-image-container">
                    <img src="../assets/img/program.png" alt="Programs Illustration" class="hero-image">
                </div>
            </div>
        </div>
    </div>
</section>

    <section class="rasta-section">
        <div class="container">
            <h2 class="rasta-section-title">Available Programs</h2>
            <p class="rasta-section-subtitle">Browse our various support programs and check your eligibility</p>
            
            <!-- Global Eligibility Check Button -->
            <div class="text-center mb-4">
                <button class="rasta-button rasta-button-primary" id="globalEligibilityBtn">
                    <i class="fas fa-check-circle me-2"></i>Check Eligibility
                </button>
            </div>
            
            <!-- Eligibility Form (Initially Hidden) -->
            <div id="eligibilityFormContainer" class="eligibility-form hidden">
                <h4 class="text-center mb-4">Check Your Eligibility</h4>
                <form id="eligibilityForm">
                    <div class="mb-4">
                        <label for="category" class="form-label fw-bold">Program Category</label>
                        <select class="form-select" id="category" required>
                            <option value="">Select a category</option>
                            <?php foreach($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category); ?>"><?php echo htmlspecialchars($category); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Dynamic form fields will be inserted here based on category -->
                    <div id="dynamicFormFields"></div>
                    
                    <div class="d-flex gap-3 justify-content-center mt-4">
                        <button type="submit" class="rasta-button rasta-button-primary">
                            <i class="fas fa-search me-2"></i>Check Eligibility
                        </button>
                        <button type="button" class="rasta-button rasta-button-secondary" id="cancelEligibility">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Category Pills -->
            <div class="category-pills">
                <button class="category-pill active" data-category="all">All Programs</button>
                <?php foreach($categories as $category): ?>
                    <button class="category-pill" data-category="<?php echo htmlspecialchars($category); ?>">
                        <?php echo htmlspecialchars($category); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            
            <!-- Programs Container -->
            <div class="row" id="programsContainer">
                <?php if(count($all_programs) > 0): ?>
                    <?php foreach($all_programs as $program): ?>
                        <?php
                        // Format dates
                        $start_date = date('M j, Y', strtotime($program['start_date']));
                        $end_date = $program['end_date'] ? date('M j, Y', strtotime($program['end_date'])) : 'Ongoing';
                        $status_class = 'status-' . $program['status'];
                        ?>
                        <div class="col-md-6 col-lg-4 mb-4 program-card-container" data-category="<?php echo htmlspecialchars($program['category']); ?>">
                            <div class="program-card">
                                <div class="program-header">
                                    <span class="program-category"><?php echo htmlspecialchars($program['category']); ?></span>
                                    <h3 class="program-title"><?php echo htmlspecialchars($program['name']); ?></h3>
                                    <p class="program-description"><?php echo htmlspecialchars($program['description']); ?></p>
                                </div>
                                <div class="program-body">
                                    <!-- Eligibility Criteria Section -->
                                    <div class="program-eligibility">
                                        <div class="eligibility-criteria">
                                            <?php
                                            $criteria_displayed = false;
                                            
                                            // GPA Criteria
                                            if (!empty($program['eligibility_gpa_min'])) {
                                                echo '<span class="criteria-badge">GPA: ' . htmlspecialchars($program['eligibility_gpa_min']) . '+</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Financial Status
                                            if ($program['eligibility_financial_status'] !== 'any') {
                                                echo '<span class="criteria-badge">Income: ' . ucfirst($program['eligibility_financial_status']) . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Location
                                            if (!empty($program['eligibility_location'])) {
                                                echo '<span class="criteria-badge">Location: ' . htmlspecialchars($program['eligibility_location']) . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Experience
                                            if ($program['eligibility_experience'] !== 'any') {
                                                echo '<span class="criteria-badge">Experience: ' . ucfirst($program['eligibility_experience']) . '+</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Household Size
                                            if (!empty($program['eligibility_household_min']) || !empty($program['eligibility_household_max'])) {
                                                $household_range = '';
                                                if (!empty($program['eligibility_household_min'])) $household_range .= $program['eligibility_household_min'] . '+';
                                                if (!empty($program['eligibility_household_max'])) $household_range .= ' up to ' . $program['eligibility_household_max'];
                                                echo '<span class="criteria-badge">Household: ' . $household_range . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Income Range
                                            if (!empty($program['eligibility_income_min']) || !empty($program['eligibility_income_max'])) {
                                                $income_range = '';
                                                if (!empty($program['eligibility_income_min'])) $income_range .= '$' . $program['eligibility_income_min'] . '+';
                                                if (!empty($program['eligibility_income_max'])) $income_range .= ' up to $' . $program['eligibility_income_max'];
                                                echo '<span class="criteria-badge">Income: ' . $income_range . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Field of Study
                                            if (!empty($program['eligibility_field_of_study'])) {
                                                echo '<span class="criteria-badge">Field: ' . htmlspecialchars($program['eligibility_field_of_study']) . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Medical Conditions
                                            if (!empty($program['eligibility_medical_conditions'])) {
                                                echo '<span class="criteria-badge">Medical: ' . htmlspecialchars($program['eligibility_medical_conditions']) . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Housing Situation
                                            if ($program['eligibility_housing_situation'] !== 'any') {
                                                echo '<span class="criteria-badge">Housing: ' . ucfirst($program['eligibility_housing_situation']) . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Family Size
                                            if (!empty($program['eligibility_family_size_min']) || !empty($program['eligibility_family_size_max'])) {
                                                $family_range = '';
                                                if (!empty($program['eligibility_family_size_min'])) $family_range .= $program['eligibility_family_size_min'] . '+';
                                                if (!empty($program['eligibility_family_size_max'])) $family_range .= ' up to ' . $program['eligibility_family_size_max'];
                                                echo '<span class="criteria-badge">Family: ' . $family_range . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Animal Experience
                                            if ($program['eligibility_animal_experience'] !== 'any') {
                                                echo '<span class="criteria-badge">Animal Exp: ' . ucfirst($program['eligibility_animal_experience']) . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Facility Type
                                            if (!empty($program['eligibility_facility_type'])) {
                                                echo '<span class="criteria-badge">Facility: ' . htmlspecialchars($program['eligibility_facility_type']) . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // Age Range
                                            if (!empty($program['eligibility_age_min']) || !empty($program['eligibility_age_max'])) {
                                                $age_range = '';
                                                if (!empty($program['eligibility_age_min'])) $age_range .= $program['eligibility_age_min'] . '+';
                                                if (!empty($program['eligibility_age_max'])) $age_range .= ' up to ' . $program['eligibility_age_max'];
                                                echo '<span class="criteria-badge">Age: ' . $age_range . '</span>';
                                                $criteria_displayed = true;
                                            }
                                            
                                            // If no specific criteria, show general message
                                            if (!$criteria_displayed) {
                                                echo '<span class="criteria-badge">Open to all eligible applicants</span>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    
                                    <div class="program-details">
                                        <div class="program-detail-item">
                                            <span class="program-detail-icon">
                                                <i class="fas fa-calendar-alt"></i>
                                            </span>
                                            <span class="program-detail-value">
                                                <strong>Start:</strong> <?php echo $start_date; ?>
                                            </span>
                                        </div>
                                        <div class="program-detail-item">
                                            <span class="program-detail-icon">
                                                <i class="fas fa-calendar-check"></i>
                                            </span>
                                            <span class="program-detail-value">
                                                <strong>End:</strong> <?php echo $end_date; ?>
                                            </span>
                                        </div>
                                        <div class="program-detail-item">
                                            <span class="program-detail-icon">
                                                <i class="fas fa-users"></i>
                                            </span>
                                            <span class="program-detail-value">
                                                <strong>Capacity:</strong> <?php echo $program['capacity']; ?> seats
                                            </span>
                                        </div>
                                        <div class="program-detail-item">
                                            <span class="program-detail-icon">
                                                <i class="fas fa-user-check"></i>
                                            </span>
                                            <span class="program-detail-value">
                                                <strong>Available:</strong> <?php echo $program['seats_left']; ?> left
                                            </span>
                                        </div>
                                        <div class="program-detail-item">
                                            <span class="program-detail-icon">
                                                <i class="fas fa-info-circle"></i>
                                            </span>
                                            <span class="program-detail-value">
                                                <span class="status-badge <?php echo $status_class; ?>">
                                                    <?php echo ucfirst($program['status']); ?>
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="program-actions">
                                        <a href="apply.php?program=<?php echo $program['id']; ?>" class="rasta-button rasta-button-primary w-100">
                                            <i class="fas fa-paper-plane me-2"></i>Apply Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="no-programs">
                            <i class="fas fa-inbox"></i>
                            <h4>No Programs Available</h4>
                            <p>There are currently no programs available. Please check back later.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- No Programs Message (Initially Hidden) -->
            <div id="noProgramsMessage" class="no-programs hidden">
                <i class="fas fa-search"></i>
                <h4>No Programs Found</h4>
                <p>No programs match your eligibility criteria. Please try different criteria or check back later.</p>
            </div>
        </div>
    </section>

    <!-- Simple Footer -->
    <?php include '../partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const globalEligibilityBtn = document.getElementById('globalEligibilityBtn');
            const eligibilityFormContainer = document.getElementById('eligibilityFormContainer');
            const programsContainer = document.getElementById('programsContainer');
            const categoryPills = document.querySelectorAll('.category-pill');
            const categorySelect = document.getElementById('category');
            const dynamicFormFields = document.getElementById('dynamicFormFields');
            const eligibilityForm = document.getElementById('eligibilityForm');
            const cancelEligibilityBtn = document.getElementById('cancelEligibility');
            const noProgramsMessage = document.getElementById('noProgramsMessage');
            
            // Show/hide eligibility form
            globalEligibilityBtn.addEventListener('click', function() {
                eligibilityFormContainer.classList.remove('hidden');
                programsContainer.classList.add('hidden');
                noProgramsMessage.classList.add('hidden');
                document.querySelectorAll('.category-pills .category-pill').forEach(pill => {
                    pill.classList.add('hidden');
                });
                globalEligibilityBtn.classList.add('hidden');
            });
            
            cancelEligibilityBtn.addEventListener('click', function() {
                eligibilityFormContainer.classList.add('hidden');
                programsContainer.classList.remove('hidden');
                document.querySelectorAll('.category-pills .category-pill').forEach(pill => {
                    pill.classList.remove('hidden');
                });
                globalEligibilityBtn.classList.remove('hidden');
                resetForm();
                filterProgramsByCategory('all');
            });
            
            // Category selection for filtering
            categoryPills.forEach(pill => {
                pill.addEventListener('click', function() {
                    categoryPills.forEach(p => p.classList.remove('active'));
                    this.classList.add('active');
                    const category = this.getAttribute('data-category');
                    filterProgramsByCategory(category);
                });
            });
            
            // Category change for eligibility form
            categorySelect.addEventListener('change', function() {
                const category = this.value;
                updateDynamicFormFields(category);
            });
            
            // Eligibility form submission
            eligibilityForm.addEventListener('submit', function(e) {
                e.preventDefault();
                checkEligibility();
            });
            
            function filterProgramsByCategory(category) {
                const programCards = document.querySelectorAll('.program-card-container');
                let visibleCount = 0;
                
                programCards.forEach(card => {
                    if (category === 'all' || card.getAttribute('data-category') === category) {
                        card.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        card.classList.add('hidden');
                    }
                });
                
                if (visibleCount === 0) {
                    noProgramsMessage.classList.remove('hidden');
                    programsContainer.classList.add('hidden');
                } else {
                    noProgramsMessage.classList.add('hidden');
                    programsContainer.classList.remove('hidden');
                }
            }
            
            // function updateDynamicFormFields(category) {
            //     dynamicFormFields.innerHTML = '';
                
            //     if (!category) return;
                
            //     switch(category) {
            //         case 'Education':
            //             dynamicFormFields.innerHTML = `
            //                 <div class="mb-3">
            //                     <label for="gpa" class="form-label fw-bold">Current GPA</label>
            //                     <input type="number" step="0.1" min="0" max="4.0" class="form-control" id="gpa" placeholder="Enter your GPA (0.0 - 4.0)" required>
            //                 </div>
            //                 <div class="mb-3">
            //                     <label for="financial_status" class="form-label fw-bold">Financial Status</label>
            //                     <select class="form-select" id="financial_status" required>
            //                         <option value="">Select your financial status</option>
            //                         <option value="low">Low Income</option>
            //                         <option value="middle">Middle Income</option>
            //                         <option value="high">High Income</option>
            //                     </select>
            //                 </div>
            //             `;
            //             break;
                        
            //         case 'Environment':
            //             dynamicFormFields.innerHTML = `
            //                 <div class="mb-3">
            //                     <label for="location" class="form-label fw-bold">Your Location</label>
            //                     <input type="text" class="form-control" id="location" placeholder="Enter your city or region" required>
            //                 </div>
            //                 <div class="mb-3">
            //                     <label for="environmental_experience" class="form-label fw-bold">Environmental Experience</label>
            //                     <select class="form-select" id="environmental_experience" required>
            //                         <option value="">Select your experience level</option>
            //                         <option value="none">No Experience</option>
            //                         <option value="beginner">Beginner</option>
            //                         <option value="intermediate">Intermediate</option>
            //                         <option value="expert">Expert</option>
            //                     </select>
            //                 </div>
            //             `;
            //             break;
                        
            //         case 'Healthcare':
            //             dynamicFormFields.innerHTML = `
            //                 <div class="mb-3">
            //                     <label for="medical_need" class="form-label fw-bold">Medical Need</label>
            //                     <textarea class="form-control" id="medical_need" placeholder="Describe your medical situation" rows="2" required></textarea>
            //                 </div>
            //                 <div class="mb-3">
            //                     <label for="income_level" class="form-label fw-bold">Income Level</label>
            //                     <select class="form-select" id="income_level" required>
            //                         <option value="">Select your income level</option>
            //                         <option value="low">Low Income</option>
            //                         <option value="middle">Middle Income</option>
            //                         <option value="high">High Income</option>
            //                     </select>
            //                 </div>
            //             `;
            //             break;
                        
            //         default:
            //             dynamicFormFields.innerHTML = `
            //                 <div class="mb-3">
            //                     <label for="general_eligibility" class="form-label fw-bold">Eligibility Description</label>
            //                     <textarea class="form-control" id="general_eligibility" placeholder="Explain your eligibility" rows="3" required></textarea>
            //                 </div>
            //             `;
            //     }
            // }

            function updateDynamicFormFields(category) {
    dynamicFormFields.innerHTML = '';
    
    if (!category) return;
    
    switch(category) {
        case 'Education':
            dynamicFormFields.innerHTML = `
                <div class="mb-3">
                    <label for="gpa" class="form-label fw-bold">Current GPA</label>
                    <input type="number" step="0.1" min="0" max="4.0" class="form-control" id="gpa" placeholder="Enter your GPA (0.0 - 4.0)" required>
                </div>
                <div class="mb-3">
                    <label for="financial_status" class="form-label fw-bold">Financial Status</label>
                    <select class="form-select" id="financial_status" required>
                        <option value="">Select your financial status</option>
                        <option value="low">Low Income</option>
                        <option value="middle">Middle Income</option>
                        <option value="high">High Income</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="field_of_study" class="form-label fw-bold">Field of Study</label>
                    <input type="text" class="form-control" id="field_of_study" placeholder="e.g., Computer Science, Medicine, Arts" required>
                </div>
            `;
            break;
            
        case 'Environment':
            dynamicFormFields.innerHTML = `
                <div class="mb-3">
                    <label for="location" class="form-label fw-bold">Your Location</label>
                    <input type="text" class="form-control" id="location" placeholder="Enter your city or region" required>
                </div>
                <div class="mb-3">
                    <label for="environmental_experience" class="form-label fw-bold">Environmental Experience</label>
                    <select class="form-select" id="environmental_experience" required>
                        <option value="">Select your experience level</option>
                        <option value="none">No Experience</option>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="expert">Expert</option>
                    </select>
                </div>
            `;
            break;
            
        case 'Healthcare':
            dynamicFormFields.innerHTML = `
                <div class="mb-3">
                    <label for="medical_need" class="form-label fw-bold">Medical Need/Condition</label>
                    <input type="text" class="form-control" id="medical_need" placeholder="e.g., diabetes, cancer treatment, physical therapy" required>
                </div>
                <div class="mb-3">
                    <label for="income_level" class="form-label fw-bold">Income Level</label>
                    <select class="form-select" id="income_level" required>
                        <option value="">Select your income level</option>
                        <option value="low">Low Income</option>
                        <option value="middle">Middle Income</option>
                        <option value="high">High Income</option>
                    </select>
                </div>
            `;
            break;
            
        case 'Social Welfare':
            dynamicFormFields.innerHTML = `
                <div class="mb-3">
                    <label for="household_size" class="form-label fw-bold">Household Size</label>
                    <input type="number" class="form-control" id="household_size" min="1" max="20" placeholder="Number of people in your household" required>
                </div>
                <div class="mb-3">
                    <label for="monthly_income" class="form-label fw-bold">Monthly Income ($)</label>
                    <input type="number" class="form-control" id="monthly_income" min="0" step="100" placeholder="Enter your total monthly income" required>
                </div>
            `;
            break;
            
        case 'Housing':
            dynamicFormFields.innerHTML = `
                <div class="mb-3">
                    <label for="current_housing" class="form-label fw-bold">Current Housing Situation</label>
                    <select class="form-select" id="current_housing" required>
                        <option value="">Select your current situation</option>
                        <option value="stable">Stable Housing</option>
                        <option value="unstable">Unstable Housing</option>
                        <option value="temporary">Temporary Housing</option>
                        <option value="homeless">Homeless</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="family_size" class="form-label fw-bold">Family Size</label>
                    <input type="number" class="form-control" id="family_size" min="1" max="20" placeholder="Number of family members" required>
                </div>
            `;
            break;
            
        case 'Animal Welfare':
            dynamicFormFields.innerHTML = `
                <div class="mb-3">
                    <label for="animal_experience" class="form-label fw-bold">Animal Care Experience</label>
                    <select class="form-select" id="animal_experience" required>
                        <option value="">Select your experience level</option>
                        <option value="none">No Experience</option>
                        <option value="some">Some Experience</option>
                        <option value="extensive">Extensive Experience</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="facility_type" class="form-label fw-bold">Type of Facility</label>
                    <input type="text" class="form-control" id="facility_type" placeholder="e.g., home with yard, apartment, rescue center" required>
                </div>
            `;
            break;
            
        default:
            // Fallback for any new/unhandled categories
            dynamicFormFields.innerHTML = `
                <div class="mb-3">
                    <label for="general_eligibility" class="form-label fw-bold">Eligibility Description</label>
                    <textarea class="form-control" id="general_eligibility" placeholder="Please explain why you are eligible for this program" rows="3" required></textarea>
                    <div class="form-text">For unlisted categories, please provide details about your eligibility.</div>
                </div>
            `;
    }
}
            
            // function checkEligibility() {
            //     const category = categorySelect.value;
            //     const formData = new FormData();
            //     formData.append('category', category);
            //     formData.append('action', 'check_eligibility');
                
            //     const inputs = dynamicFormFields.querySelectorAll('input, select, textarea');
            //     let isValid = true;
                
            //     inputs.forEach(input => {
            //         if (input.hasAttribute('required') && !input.value.trim()) {
            //             isValid = false;
            //             input.classList.add('is-invalid');
            //         } else {
            //             input.classList.remove('is-invalid');
            //             formData.append(input.id, input.value);
            //         }
            //     });
                
            //     if (!isValid) {
            //         alert('Please fill in all required fields.');
            //         return;
            //     }
                
            //     const submitBtn = eligibilityForm.querySelector('button[type="submit"]');
            //     const originalText = submitBtn.innerHTML;
            //     submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Checking...';
            //     submitBtn.disabled = true;
                
            //     const xhr = new XMLHttpRequest();
            //     xhr.open('POST', 'check_eligibility.php', true);
            //     xhr.onload = function() {
            //         submitBtn.innerHTML = originalText;
            //         submitBtn.disabled = false;
                    
            //         if (xhr.status === 200) {
            //             try {
            //                 const response = JSON.parse(xhr.responseText);
            //                 if (response.success) {
            //                     displayEligiblePrograms(response.programs);
            //                 } else {
            //                     alert('Error: ' + response.message);
            //                 }
            //             } catch (e) {
            //                 alert('Error processing response. Please try again.');
            //             }
            //         } else {
            //             alert('Error checking eligibility. Please try again.');
            //         }
            //     };
                
            //     xhr.onerror = function() {
            //         submitBtn.innerHTML = originalText;
            //         submitBtn.disabled = false;
            //         alert('Network error. Please check your connection and try again.');
            //     };
                
            //     xhr.send(formData);
            // }
            function checkEligibility() {
    const category = categorySelect.value;
    const formData = new FormData();
    formData.append('category', category);
    formData.append('action', 'check_eligibility');
    
    const inputs = dynamicFormFields.querySelectorAll('input, select, textarea');
    let isValid = true;
    
    inputs.forEach(input => {
        if (input.hasAttribute('required') && !input.value.trim()) {
            isValid = false;
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
            // Use the input name or id as the form data key
            formData.append(input.id, input.value);
        }
    });
    
    if (!isValid) {
        alert('Please fill in all required fields.');
        return;
    }
    
    // For categories using the fallback textarea, we need to map it to expected fields
    if (category && !['Education', 'Environment', 'Healthcare', 'Social Welfare', 'Housing', 'Animal Welfare'].includes(category)) {
        // For unhandled categories, we don't do specific validation - backend will accept all
        formData.append('general_eligibility', document.getElementById('general_eligibility').value);
    }
    
    const submitBtn = eligibilityForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Checking...';
    submitBtn.disabled = true;
    
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'check_eligibility.php', true);
    xhr.onload = function() {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        if (xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    displayEligiblePrograms(response.programs);
                } else {
                    alert('Error: ' + response.message);
                }
            } catch (e) {
                alert('Error processing response. Please try again.');
            }
        } else {
            alert('Error checking eligibility. Please try again.');
        }
    };
    
    xhr.onerror = function() {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        alert('Network error. Please check your connection and try again.');
    };
    
    xhr.send(formData);
}
            
            function displayEligiblePrograms(programs) {
                eligibilityFormContainer.classList.add('hidden');
                programsContainer.classList.remove('hidden');
                globalEligibilityBtn.classList.remove('hidden');
                document.querySelectorAll('.category-pills .category-pill').forEach(pill => {
                    pill.classList.remove('hidden');
                });
                
                programsContainer.innerHTML = '';
                
                if (programs.length === 0) {
                    noProgramsMessage.classList.remove('hidden');
                    return;
                }
                
                programs.forEach(program => {
                    const start_date = new Date(program.start_date).toLocaleDateString('en-US', { 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric' 
                    });
                    const end_date = program.end_date ? 
                        new Date(program.end_date).toLocaleDateString('en-US', { 
                            year: 'numeric', 
                            month: 'short', 
                            day: 'numeric' 
                        }) : 'Ongoing';
                    
                    const status_class = 'status-' + program.status;
                    
                    const programCard = `
                        <div class="col-md-6 col-lg-4 mb-4 program-card-container" data-category="${program.category}">
                            <div class="program-card">
                                <div class="program-header">
                                    <span class="program-category">${program.category}</span>
                                    <h3 class="program-title">${program.name}</h3>
                                    <p class="program-description">${program.description}</p>
                                </div>
                                <div class="program-body">
                                    <div class="program-eligibility">
                                        <div class="eligibility-criteria">
                                            ${generateEligibilityBadges(program)}
                                        </div>
                                    </div>
                                    
                                    <div class="program-details">
                                        <div class="program-detail-item">
                                            <span class="program-detail-icon">
                                                <i class="fas fa-calendar-alt"></i>
                                            </span>
                                            <span class="program-detail-value">
                                                <strong>Start:</strong> ${start_date}
                                            </span>
                                        </div>
                                        <div class="program-detail-item">
                                            <span class="program-detail-icon">
                                                <i class="fas fa-calendar-check"></i>
                                            </span>
                                            <span class="program-detail-value">
                                                <strong>End:</strong> ${end_date}
                                            </span>
                                        </div>
                                        <div class="program-detail-item">
                                            <span class="program-detail-icon">
                                                <i class="fas fa-users"></i>
                                            </span>
                                            <span class="program-detail-value">
                                                <strong>Capacity:</strong> ${program.capacity} seats
                                            </span>
                                        </div>
                                        <div class="program-detail-item">
                                            <span class="program-detail-icon">
                                                <i class="fas fa-user-check"></i>
                                            </span>
                                            <span class="program-detail-value">
                                                <strong>Available:</strong> ${program.seats_left} left
                                            </span>
                                        </div>
                                        <div class="program-detail-item">
                                            <span class="program-detail-icon">
                                                <i class="fas fa-info-circle"></i>
                                            </span>
                                            <span class="program-detail-value">
                                                <span class="status-badge ${status_class}">
                                                    ${program.status.charAt(0).toUpperCase() + program.status.slice(1)}
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="program-actions">
                                        <a href="apply.php?program=${program.id}" class="rasta-button rasta-button-primary w-100">
                                            <i class="fas fa-paper-plane me-2"></i>Apply Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    programsContainer.innerHTML += programCard;
                });
                
                noProgramsMessage.classList.add('hidden');
                
                categoryPills.forEach(pill => {
                    pill.classList.remove('active');
                    if (pill.getAttribute('data-category') === 'all') {
                        pill.classList.add('active');
                    }
                });
            }
            
            function generateEligibilityBadges(program) {
                let badges = '';
                let criteria_displayed = false;
                
                if (program.eligibility_gpa_min) {
                    badges += `<span class="criteria-badge">GPA: ${program.eligibility_gpa_min}+</span>`;
                    criteria_displayed = true;
                }
                
                if (program.eligibility_financial_status !== 'any') {
                    badges += `<span class="criteria-badge">Income: ${program.eligibility_financial_status.charAt(0).toUpperCase() + program.eligibility_financial_status.slice(1)}</span>`;
                    criteria_displayed = true;
                }
                
                if (program.eligibility_location) {
                    badges += `<span class="criteria-badge">Location: ${program.eligibility_location}</span>`;
                    criteria_displayed = true;
                }
                
                if (!criteria_displayed) {
                    badges = '<span class="criteria-badge">Open to all eligible applicants</span>';
                }
                
                return badges;
            }
            
            function resetForm() {
                eligibilityForm.reset();
                dynamicFormFields.innerHTML = '';
            }
            
            // Initialize
            filterProgramsByCategory('all');
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>