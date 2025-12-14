<?php
include '../config/config.php';

header('Content-Type: application/json');

if ($_POST['action'] === 'check_eligibility') {
    $category = $conn->real_escape_string($_POST['category']);
    $eligible_programs = [];
    
    
    $sql = "SELECT * FROM programs WHERE request_status = 'approved' AND category = '$category' AND seats_left > 0";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $is_eligible = checkProgramEligibility($row, $_POST);
            if ($is_eligible) {
                $eligible_programs[] = $row;
            }
        }
    }
    
    echo json_encode([
        'success' => true,
        'programs' => $eligible_programs,
        'count' => count($eligible_programs)
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid action'
    ]);
}

// function checkProgramEligibility($program, $user_data) {
//     $category = $user_data['category'];
    
//     switch($category) {
//         case 'Education':
//             return checkEducationEligibility($program, $user_data);
            
//         case 'Environment':
//             return checkEnvironmentEligibility($program, $user_data);
            
//         case 'Healthcare':
//             return checkHealthcareEligibility($program, $user_data);
            
//         case 'Social Welfare':
//             return checkSocialWelfareEligibility($program, $user_data);
            
//         case 'Housing':
//             return checkHousingEligibility($program, $user_data);
            
//         case 'Animal Welfare':
//             return checkAnimalWelfareEligibility($program, $user_data);
            
//         default:
//             return true;
//     }
// }

function checkProgramEligibility($program, $user_data) {
    $category = $user_data['category'];
    
    // For unhandled categories or those using general eligibility, return true
    // since we can't validate free text effectively
    if (!in_array($category, ['Education', 'Environment', 'Healthcare', 'Social Welfare', 'Housing', 'Animal Welfare'])) {
        return true;
    }
    
    switch($category) {
        case 'Education':
            return checkEducationEligibility($program, $user_data);
            
        case 'Environment':
            return checkEnvironmentEligibility($program, $user_data);
            
        case 'Healthcare':
            return checkHealthcareEligibility($program, $user_data);
            
        case 'Social Welfare':
            return checkSocialWelfareEligibility($program, $user_data);
            
        case 'Housing':
            return checkHousingEligibility($program, $user_data);
            
        case 'Animal Welfare':
            return checkAnimalWelfareEligibility($program, $user_data);
            
        default:
            return true;
    }
}

function checkEducationEligibility($program, $user_data) {
    $eligible = true;
    
    // Check GPA
    if ($program['eligibility_gpa_min'] !== null) {
        $gpa = floatval($user_data['gpa']);
        if ($gpa < floatval($program['eligibility_gpa_min'])) {
            $eligible = false;
        }
    }
    
    // Check financial status
    if ($program['eligibility_financial_status'] !== 'any') {
        $financial_status = $user_data['financial_status'];
        if ($financial_status !== $program['eligibility_financial_status']) {
            $eligible = false;
        }
    }
    
    // Check field of study
    if (!empty($program['eligibility_field_of_study'])) {
        $field_of_study = strtolower($user_data['field_of_study']);
        $required_fields = explode(',', strtolower($program['eligibility_field_of_study']));
        $field_match = false;
        foreach ($required_fields as $field) {
            if (strpos($field_of_study, trim($field)) !== false) {
                $field_match = true;
                break;
            }
        }
        if (!$field_match) {
            $eligible = false;
        }
    }
    
    return $eligible;
}

function checkEnvironmentEligibility($program, $user_data) {
    $eligible = true;
    
    // Check location
    if (!empty($program['eligibility_location'])) {
        $location = strtolower($user_data['location']);
        $required_locations = explode(',', strtolower($program['eligibility_location']));
        $location_match = false;
        foreach ($required_locations as $req_location) {
            if (strpos($location, trim($req_location)) !== false) {
                $location_match = true;
                break;
            }
        }
        if (!$location_match) {
            $eligible = false;
        }
    }
    
    // Check experience
    if ($program['eligibility_experience'] !== 'any') {
        $experience = $user_data['environmental_experience'];
        $experience_levels = ['none' => 0, 'beginner' => 1, 'intermediate' => 2, 'expert' => 3];
        $user_level = $experience_levels[$experience] ?? 0;
        $required_level = $experience_levels[$program['eligibility_experience']] ?? 0;
        
        if ($user_level < $required_level) {
            $eligible = false;
        }
    }
    
    return $eligible;
}

function checkHealthcareEligibility($program, $user_data) {
    $eligible = true;
    
    // Check income level
    if ($program['eligibility_financial_status'] !== 'any') {
        $income_level = $user_data['income_level'];
        if ($income_level !== $program['eligibility_financial_status']) {
            $eligible = false;
        }
    }
    
    // Check medical conditions
    if (!empty($program['eligibility_medical_conditions'])) {
        $medical_need = strtolower($user_data['medical_need']);
        $required_conditions = explode(',', strtolower($program['eligibility_medical_conditions']));
        $condition_match = false;
        foreach ($required_conditions as $condition) {
            if (strpos($medical_need, trim($condition)) !== false) {
                $condition_match = true;
                break;
            }
        }
        if (!$condition_match) {
            $eligible = false;
        }
    }
    
    return $eligible;
}

function checkSocialWelfareEligibility($program, $user_data) {
    $eligible = true;
    
    // Check household size
    $household_size = intval($user_data['household_size']);
    if ($program['eligibility_household_min'] !== null && $household_size < $program['eligibility_household_min']) {
        $eligible = false;
    }
    if ($program['eligibility_household_max'] !== null && $household_size > $program['eligibility_household_max']) {
        $eligible = false;
    }
    
    // Check income
    $monthly_income = floatval($user_data['monthly_income']);
    if ($program['eligibility_income_min'] !== null && $monthly_income < $program['eligibility_income_min']) {
        $eligible = false;
    }
    if ($program['eligibility_income_max'] !== null && $monthly_income > $program['eligibility_income_max']) {
        $eligible = false;
    }
    
    return $eligible;
}

function checkHousingEligibility($program, $user_data) {
    $eligible = true;
    
    // Check housing situation
    if ($program['eligibility_housing_situation'] !== 'any') {
        $current_housing = $user_data['current_housing'];
        $housing_priority = ['stable' => 0, 'unstable' => 1, 'temporary' => 2, 'homeless' => 3];
        $user_priority = $housing_priority[$current_housing] ?? 0;
        $required_priority = $housing_priority[$program['eligibility_housing_situation']] ?? 0;
        
        if ($user_priority < $required_priority) {
            $eligible = false;
        }
    }
    
    // Check family size
    $family_size = intval($user_data['family_size']);
    if ($program['eligibility_family_size_min'] !== null && $family_size < $program['eligibility_family_size_min']) {
        $eligible = false;
    }
    if ($program['eligibility_family_size_max'] !== null && $family_size > $program['eligibility_family_size_max']) {
        $eligible = false;
    }
    
    return $eligible;
}

function checkAnimalWelfareEligibility($program, $user_data) {
    $eligible = true;
    
    // Check animal experience
    if ($program['eligibility_animal_experience'] !== 'any') {
        $animal_experience = $user_data['animal_experience'];
        $experience_levels = ['none' => 0, 'some' => 1, 'extensive' => 2];
        $user_level = $experience_levels[$animal_experience] ?? 0;
        $required_level = $experience_levels[$program['eligibility_animal_experience']] ?? 0;
        
        if ($user_level < $required_level) {
            $eligible = false;
        }
    }
    
    // Check facility type
    if (!empty($program['eligibility_facility_type'])) {
        $facility_type = strtolower($user_data['facility_type']);
        $required_facilities = explode(',', strtolower($program['eligibility_facility_type']));
        $facility_match = false;
        foreach ($required_facilities as $facility) {
            if (strpos($facility_type, trim($facility)) !== false) {
                $facility_match = true;
                break;
            }
        }
        if (!$facility_match) {
            $eligible = false;
        }
    }
    
    return $eligible;
}

$conn->close();
?>