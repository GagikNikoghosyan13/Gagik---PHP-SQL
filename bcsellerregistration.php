
<?php
session_start();

require_once __DIR__ . "/../Functions/serverdatabase.php";

// Get all countries
$countriesQuery = $serverdb->query("
    SELECT country_id, country_name, iso2, calling_code
    FROM countries
    ORDER BY country_name ASC
");

$countries = $countriesQuery->fetchAll();


// Get all phone types
$phoneTypesQuery = $serverdb->query("
    SELECT phone_type_id, type_code, type_name, description
    FROM phone_types
    ORDER BY type_name ASC
");

$phoneTypes = $phoneTypesQuery->fetchAll();

$error = "";
$isNewSeller = isset($_SESSION["pending_seller_signup"]);

// Existing seller must be logged in.
if (!$isNewSeller) {
    if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "seller") {
        header("Location: bccreateacc.php");
        exit;
    }

    // Check whether this seller already completed registration.
    $check = $serverdb->prepare(
        "SELECT id FROM seller_profiles WHERE user_id = :user_id LIMIT 1"
    );

    $check->execute([
        ":user_id" => $_SESSION["user_id"]
    ]);

    if ($check->fetch()) {
        header("Location: bcsellerhome.php");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $sellerType = $_POST["seller_type"] ?? "";
    $storeName = trim($_POST["store_name"] ?? "");
    $firstName = trim($_POST["first_name"] ?? "");
    $lastName = trim($_POST["last_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $country = trim($_POST["country"] ?? "");

    $legalForm = $_POST["legal_form"] ?? null;
    $otherLegalEntity = trim($_POST["other_legal_entity"] ?? "");
    $legalBusinessName = trim($_POST["legal_business_name"] ?? "");
    $registrationNumber = trim($_POST["registration_number"] ?? "");
    $registeredAddress = trim($_POST["registered_address"] ?? "");

    if (!in_array($sellerType, ["individual", "business"], true)) {
        $error = "Please select a valid seller type.";
    } elseif (
        $storeName === "" ||
        $firstName === "" ||
        $lastName === "" ||
        $country === ""
    ) {
        $error = "Please complete all required fields.";
    } elseif (
        $sellerType === "business" &&
        (
            !in_array($legalForm, [
                "individual_entrepreneur",
                "llc",
                "other"
            ], true) ||
            $legalBusinessName === "" ||
            $registrationNumber === "" ||
            $registeredAddress === "" ||
            ($legalForm === "other" && $otherLegalEntity === "")
        )
    ) {
        $error = "Please complete all required business information.";
    } else {

        try {

            $serverdb->beginTransaction();

            if ($isNewSeller) {

                $pending = $_SESSION["pending_seller_signup"];

                // Create the actual seller account only now.
                $createUser = $serverdb->prepare(
                    "INSERT INTO users (username, email, password, role)
                     VALUES (:username, :email, :password, 'seller')"
                );

                $createUser->execute([
                    ":username" => $pending["username"],
                    ":email" => $pending["email"],
                    ":password" => $pending["password"]
                ]);

                $userId = (int) $serverdb->lastInsertId();

            } else {

                $userId = (int) $_SESSION["user_id"];

            }

            // Save the seller's profile.
            $insertProfile = $serverdb->prepare(
                "INSERT INTO seller_profiles (
                    user_id,
                    seller_type,
                    store_name,
                    first_name,
                    last_name,
                    phone,
                    country,
                    legal_form,
                    other_legal_entity,
                    legal_business_name,
                    registration_number,
                    registered_address
                ) VALUES (
                    :user_id,
                    :seller_type,
                    :store_name,
                    :first_name,
                    :last_name,
                    :phone,
                    :country,
                    :legal_form,
                    :other_legal_entity,
                    :legal_business_name,
                    :registration_number,
                    :registered_address
                )"
            );

            $insertProfile->execute([
                ":user_id" => $userId,
                ":seller_type" => $sellerType,
                ":store_name" => $storeName,
                ":first_name" => $firstName,
                ":last_name" => $lastName,
                ":phone" => $phone !== "" ? $phone : null,
                ":country" => $country,
                ":legal_form" => $sellerType === "business" ? $legalForm : null,
                ":other_legal_entity" => (
                    $sellerType === "business" && $legalForm === "other"
                ) ? $otherLegalEntity : null,
                ":legal_business_name" => $sellerType === "business" ? $legalBusinessName : null,
                ":registration_number" => $sellerType === "business" ? $registrationNumber : null,
                ":registered_address" => $sellerType === "business" ? $registeredAddress : null
            ]);

            $serverdb->commit();

            if ($isNewSeller) {
                $pending = $_SESSION["pending_seller_signup"];

                unset($_SESSION["pending_seller_signup"]);

                session_regenerate_id(true);

                $_SESSION["user_id"] = $userId;
                $_SESSION["username"] = $pending["username"];
                $_SESSION["role"] = "seller";
            }

            header("Location: bcsellerhome.php");
            exit;

        } catch (PDOException $e) {
            if ($serverdb->inTransaction()) {
                $serverdb->rollBack();
            }

            error_log("BestCart seller registration error: " . $e->getMessage());
            $error = "Registration could not be completed. Please try again.";
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Seller Registration | BestCart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../Design/sellersitedesign.css">

    <style>
        .seller-registration-container {
            max-width: 850px;
            margin: 55px auto;
            padding: 20px;
        }

        .seller-registration-card {
            background: #fff;
            color: #222;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .seller-registration-card h1 {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .seller-registration-card .subtitle {
            color: #777;
            margin-bottom: 28px;
        }

        .seller-registration-card .form-label {
            font-weight: 600;
        }

        .seller-registration-card .form-control,
        .seller-registration-card .form-select {
            padding: 11px;
        }

        .seller-type-option {
            border: 2px solid #ddd;
            border-radius: 12px;
            padding: 18px;
            cursor: pointer;
            height: 100%;
        }

        .seller-type-option:has(input:checked) {
            border-color: #198754;
            background: #f0fff5;
        }

        .seller-type-option input {
            margin-right: 8px;
        }

        .business-fields {
            display: none;
        }

        .section-heading {
            font-size: 1.15rem;
            font-weight: 700;
            margin-top: 30px;
            margin-bottom: 18px;
        }

        .seller-submit {
            background: #198754;
            border: none;
            padding: 13px;
            font-weight: 600;
        }

        .seller-submit:hover {
            background: #146c43;
        }
    </style>
</head>

<body>

<div class="seller-registration-container">

    <div class="seller-registration-card">

        <h1>Become a BestCart Seller</h1>

        <p class="subtitle">
            Complete your seller information to set up your store.
        </p>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <h2 class="section-heading">1. Choose your seller type</h2>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label class="seller-type-option d-block">
                        <input
                            type="radio"
                            name="seller_type"
                            value="individual"
                            checked
                        >
                        <strong>Individual Seller</strong>
                        <p class="text-muted mb-0 mt-2">
                            I want to sell as an individual.
                        </p>
                    </label>
                </div>

                <div class="col-md-6">
                    <label class="seller-type-option d-block">
                        <input
                            type="radio"
                            name="seller_type"
                            value="business"
                        >
                        <strong>Registered Business</strong>
                        <p class="text-muted mb-0 mt-2">
                            I represent a registered business.
                        </p>
                    </label>
                </div>

            </div>


            <h2 class="section-heading">2. Store information</h2>

            <div class="mb-3">
                <label class="form-label">Store Name *</label>
                <input
                    type="text"
                    name="store_name"
                    class="form-control"
                    maxlength="100"
                    required
                >
            </div>


            <h2 class="section-heading">3. Seller information</h2>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">First Name *</label>
                    <input
                        type="text"
                        name="first_name"
                        class="form-control"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Last Name *</label>
                    <input
                        type="text"
                        name="last_name"
                        class="form-control"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="col-12">
                    <label class="form-label">Phone Number</label>
                    <input
                        type="tel"
                        name="phone"
                        class="form-control"
                        maxlength="30"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Country *</label>
                    <input
                        type="text"
                        name="country"
                        class="form-control"
                        maxlength="100"
                        required
                    >
                </div>


            </div>


            <div class="business-fields" id="businessFields">

                <h2 class="section-heading">4. Business information</h2>

                <div class="mb-3">
                    <label class="form-label">Legal Form *</label>

                    <select name="legal_form" id="legalForm" class="form-select">
                        <option value="">Select legal form</option>
                        <option value="individual_entrepreneur">
                            Individual Entrepreneur (IE)
                        </option>
                        <option value="llc">
                            Limited Liability Company (LLC)
                        </option>
                        <option value="other">
                            Other Legal Entity
                            
                        </option>
                    </select>
                    <div id="otherLegalEntityField" class="mt-3" style="display: none;">
    <label class="form-label">Specify Legal Entity *</label>

    <input
        type="text"
        name="other_legal_entity"
        id="otherLegalEntity"
        class="form-control"
        placeholder="Enter legal entity type"
        maxlength="150"
    >
</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Legal Business Name *</label>
                    <input
                        type="text"
                        name="legal_business_name"
                        id="legalBusinessName"
                        class="form-control"
                        maxlength="255"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Registration Number *</label>
                    <input
                        type="text"
                        name="registration_number"
                        id="registrationNumber"
                        class="form-control"
                        maxlength="100"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Registered Business Address *</label>
                    <input
                        type="text"
                        name="registered_address"
                        id="registeredAddress"
                        class="form-control"
                        maxlength="255"
                    >
                </div>

            </div>


            <div class="mt-4">
                <button type="submit" class="btn btn-success seller-submit w-100">
                    Complete Seller Registration
                </button>
            </div>

        </form>

    </div>

</div>

<script>
const sellerTypeInputs = document.querySelectorAll(
    'input[name="seller_type"]'
);

const businessFields = document.getElementById("businessFields");

const businessInputs = [
    document.getElementById("legalForm"),
    document.getElementById("legalBusinessName"),
    document.getElementById("registrationNumber"),
    document.getElementById("registeredAddress")
];
const legalForm = document.getElementById("legalForm");
const otherLegalEntityField = document.getElementById("otherLegalEntityField");
const otherLegalEntity = document.getElementById("otherLegalEntity");
function updateSellerForm() {
    const selected = document.querySelector(
        'input[name="seller_type"]:checked'
    ).value;

    const isBusiness = selected === "business";

    businessFields.style.display = isBusiness ? "block" : "none";

    businessInputs.forEach(input => {
        input.required = isBusiness;
    });

    const isOther = isBusiness && legalForm.value === "other";

    otherLegalEntityField.style.display = isOther ? "block" : "none";
    otherLegalEntity.required = isOther;

    if (!isOther) {
        otherLegalEntity.value = "";
    }
}

sellerTypeInputs.forEach(input => {
    input.addEventListener("change", updateSellerForm);
});

legalForm.addEventListener("change", updateSellerForm);

updateSellerForm();

</script>

</body>
</html>
