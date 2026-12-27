<?php
require_once "../includes/auth_check.php";
require_once "../includes/role_check.php";
require_role(["sanatorium_admin", "doctor"]);
require_once "../config/db.php";

$resident_id = isset($_GET["resident_id"]) ? (int)$_GET["resident_id"] : 0;
if ($resident_id <= 0) {
    die("Не указан постоялец.");
}

// Получаем постояльца
$stmt = $conn->prepare("SELECT * FROM residents WHERE id = ?");
$stmt->bind_param("i", $resident_id);
$stmt->execute();
$resident = $stmt->get_result()->fetch_assoc();
if (!$resident) die("Постоялец не найден.");

// Получаем или создаём карту
$stmt = $conn->prepare("SELECT * FROM medical_cards WHERE resident_id = ?");
$stmt->bind_param("i", $resident_id);
$stmt->execute();
$card = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fields = [
        "card_number","full_name","birth_date","gender","admission_type","admission_datetime",
        "admission_hours_after_onset","referred_by","referred_org","referral_number","referral_date",
        "admission_current_year","care_form","department","bed_profile","ward_number",
        "transferred_department","transferred_datetime","discharge_datetime","days_in_organization",
        "diagnosis_referral","diagnosis_referral_mkb","preliminary_diagnosis","preliminary_mkb","preliminary_datetime",
        "main_disease","main_disease_mkb","complications","complications_mkb","external_cause","external_cause_mkb",
        "concomitant","concomitant_mkb","additional_info",
        "history_tuberculosis","history_hiv","history_hepatitis","history_syphilis","history_covid",
        "pediculosis_check","pediculosis_result","allergies","transfusions","blood_group","rh_factor","kell_antigen","blood_other",
        "outcome","outcome_org","result","death_department","death_datetime","death_pregnant",
        "sick_leave_number","sick_leave_date","sick_leave_duplicate","sick_leave_from","sick_leave_to","sick_leave_return","sick_leave_other",
        "mse_referral_date","contact_person","additional_patient_info","attending_doctor","attending_doctor_signature",
        "head_of_department","head_signature",
        "citizenship","identity_document","identity_series","identity_number","phone","email",
        "reg_residence","reg_stay","locality","marital_status","education","occupation","children_status",
        "work_place","position","disability_group","radiation_exposure","oms_policy","oms_issue_date",
        "insurance_org","snils","payment_type",
        "primary_exam_datetime","primary_complaints","primary_anamnesis_disease","primary_anamnesis_life","sick_leave_info",
        "primary_physical","primary_condition_severity","glasgow_scale","skin_assessment","edema","mucous_assessment",
        "subcutaneous_fat","lymph_nodes","musculoskeletal","lungs_auscultation","heart_percussion_auscultation",
        "abdomen_palpation","spleen","stool","peritoneum_symptoms","rectal_exam","urogenital_exam","urination",
        "meningeal_symptoms","temperature","heart_rate","blood_pressure","height_cm","weight_kg","respiratory_rate",
        "oxygen_saturation","primary_other","primary_diagnosis","primary_diagnosis_reason","primary_care_reason",
        "primary_interventions","primary_exam_plan","primary_treatment_plan","primary_prescriptions",
        "primary_doctor","primary_doctor_signature",
        "followup_exam_datetime","followup_complaints","followup_anamnesis_disease","followup_anamnesis_life",
        "followup_physical","followup_diagnosis","followup_main_disease","followup_complications","followup_external_cause",
        "followup_concomitant","followup_additional","followup_diagnosis_reason","followup_prescriptions",
        "followup_interventions","followup_exam_plan","followup_treatment_plan","followup_epicrisis",
        "followup_doctor","followup_doctor_signature"
    ];
    $data = [];
    foreach ($fields as $f) {
        $data[$f] = $_POST[$f] ?? null;
    }

    if ($card) {
        $set = implode(",", array_map(fn($f) => "$f = ?", $fields));
        $types = str_repeat("s", count($fields)) . "i";
        $values = array_values($data);
        $values[] = $resident_id;
        $stmt = $conn->prepare("UPDATE medical_cards SET $set WHERE resident_id = ?");
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
    } else {
        $cols = array_merge(["resident_id"], $fields);
        $placeholders = implode(",", array_fill(0, count($cols), "?"));
        $types = "i" . str_repeat("s", count($fields));
        $values = array_merge([$resident_id], array_values($data));
        $stmt = $conn->prepare("INSERT INTO medical_cards (" . implode(",", $cols) . ") VALUES ($placeholders)");
        $stmt->bind_param($types, ...$values);
        $stmt->execute();
    }
    header("Location: card.php?resident_id=$resident_id&saved=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Медицинская карта — <?= htmlspecialchars($resident["full_name"]) ?></title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .card-section { margin-bottom: 30px; }
        .card-section h3 { background: #eef; padding: 6px; }
        label { display: block; margin-bottom: 6px; }
        input[type=text], input[type=date], input[type=datetime-local], textarea, select { width: 100%; max-width: 600px; }
    </style>
</head>
<body>
<h1>Медицинская карта пациента (форма 003/у)</h1>
<p><strong>Постоялец:</strong> <?= htmlspecialchars($resident["full_name"]) ?></p>
<?php if (isset($_GET["saved"])): ?>
    <p style="color:green;">Карта сохранена.</p>
<?php endif; ?>

<form method="post">
    <div class="card-section">
        <h3>1. Общие сведения</h3>
        <label>Номер медицинской карты: <input type="text" name="card_number" value="<?= htmlspecialchars($card["card_number"] ?? "") ?>"></label>
        <label>ФИО пациента: <input type="text" name="full_name" value="<?= htmlspecialchars($card["full_name"] ?? $resident["full_name"]) ?>"></label>
        <label>Дата рождения: <input type="date" name="birth_date" value="<?= htmlspecialchars($card["birth_date"] ?? "") ?>"></label>
        <label>Пол (1-мужской, 2-женский): <input type="text" name="gender" value="<?= htmlspecialchars($card["gender"] ?? "") ?>"></label>
        <label>Поступил в стационар (1) / дневной (2): <input type="text" name="admission_type" value="<?= htmlspecialchars($card["admission_type"] ?? "") ?>"></label>
        <label>Дата и время поступления: <input type="datetime-local" name="admission_datetime" value="<?= !empty($card["admission_datetime"]) ? date('Y-m-d\TH:i', strtotime($card["admission_datetime"])) : "" ?>"></label>
        <label>Поступил через ___ часов после начала заболевания: <input type="text" name="admission_hours_after_onset" value="<?= htmlspecialchars($card["admission_hours_after_onset"] ?? "") ?>"></label>
        <label>Направлен (1-поликлиника,2-скорая,3-полиция,4-сам,5-другое): <input type="text" name="referred_by" value="<?= htmlspecialchars($card["referred_by"] ?? "") ?>"></label>
        <label>Направившая организация: <input type="text" name="referred_org" value="<?= htmlspecialchars($card["referred_org"] ?? "") ?>"></label>
        <label>Номер и дата направления: <input type="text" name="referral_number" value="<?= htmlspecialchars($card["referral_number"] ?? "") ?>"> <input type="date" name="referral_date" value="<?= htmlspecialchars($card["referral_date"] ?? "") ?>"></label>
        <label>Поступил в текущем году (1-первично,2-повторно): <input type="text" name="admission_current_year" value="<?= htmlspecialchars($card["admission_current_year"] ?? "") ?>"></label>
        <label>Форма помощи (1-плановая,2-экстренная): <input type="text" name="care_form" value="<?= htmlspecialchars($card["care_form"] ?? "") ?>"></label>
        <label>Отделение: <input type="text" name="department" value="<?= htmlspecialchars($card["department"] ?? "") ?>"></label>
        <label>Профиль коек: <input type="text" name="bed_profile" value="<?= htmlspecialchars($card["bed_profile"] ?? "") ?>"></label>
        <label>Палата №: <input type="text" name="ward_number" value="<?= htmlspecialchars($card["ward_number"] ?? "") ?>"></label>
        <label>Переведен в отделение: <input type="text" name="transferred_department" value="<?= htmlspecialchars($card["transferred_department"] ?? "") ?>"></label>
        <label>Дата и время перевода: <input type="datetime-local" name="transferred_datetime" value="<?= !empty($card["transferred_datetime"]) ? date('Y-m-d\TH:i', strtotime($card["transferred_datetime"])) : "" ?>"></label>
        <label>Выписан (дата и время): <input type="datetime-local" name="discharge_datetime" value="<?= !empty($card["discharge_datetime"]) ? date('Y-m-d\TH:i', strtotime($card["discharge_datetime"])) : "" ?>"></label>
        <label>Количество дней нахождения: <input type="text" name="days_in_organization" value="<?= htmlspecialchars($card["days_in_organization"] ?? "") ?>"></label>
    </div>

    <div class="card-section">
        <h3>2. Диагнозы</h3>
        <label>Диагноз при направлении: <textarea name="diagnosis_referral"><?= htmlspecialchars($card["diagnosis_referral"] ?? "") ?></textarea></label>
        <label>Код МКБ: <input type="text" name="diagnosis_referral_mkb" value="<?= htmlspecialchars($card["diagnosis_referral_mkb"] ?? "") ?>"></label>
        <label>Предварительный диагноз: <textarea name="preliminary_diagnosis"><?= htmlspecialchars($card["preliminary_diagnosis"] ?? "") ?></textarea></label>
        <label>Дата и время установления: <input type="datetime-local" name="preliminary_datetime" value="<?= !empty($card["preliminary_datetime"]) ? date('Y-m-d\TH:i', strtotime($card["preliminary_datetime"])) : "" ?>"></label>
        <label>Основное заболевание: <textarea name="main_disease"><?= htmlspecialchars($card["main_disease"] ?? "") ?></textarea></label>
        <label>Код МКБ: <input type="text" name="main_disease_mkb" value="<?= htmlspecialchars($card["main_disease_mkb"] ?? "") ?>"></label>
        <label>Осложнения: <textarea name="complications"><?= htmlspecialchars($card["complications"] ?? "") ?></textarea></label>
        <label>Код МКБ: <input type="text" name="complications_mkb" value="<?= htmlspecialchars($card["complications_mkb"] ?? "") ?>"></label>
        <label>Внешняя причина (травмы, отравления): <textarea name="external_cause"><?= htmlspecialchars($card["external_cause"] ?? "") ?></textarea></label>
        <label>Код МКБ: <input type="text" name="external_cause_mkb" value="<?= htmlspecialchars($card["external_cause_mkb"] ?? "") ?>"></label>
        <label>Сопутствующие заболевания: <textarea name="concomitant"><?= htmlspecialchars($card["concomitant"] ?? "") ?></textarea></label>
        <label>Код МКБ: <input type="text" name="concomitant_mkb" value="<?= htmlspecialchars($card["concomitant_mkb"] ?? "") ?>"></label>
        <label>Дополнительные сведения: <textarea name="additional_info"><?= htmlspecialchars($card["additional_info"] ?? "") ?></textarea></label>
    </div>

    <div class="card-section">
        <h3>3. Анамнез</h3>
        <label>Туберкулез (1-да, 0-нет): <input type="text" name="history_tuberculosis" value="<?= htmlspecialchars($card["history_tuberculosis"] ?? "") ?>"></label>
        <label>ВИЧ-инфекция (1-да, 0-нет): <input type="text" name="history_hiv" value="<?= htmlspecialchars($card["history_hiv"] ?? "") ?>"></label>
        <label>Вирусные гепатиты (1-да, 0-нет): <input type="text" name="history_hepatitis" value="<?= htmlspecialchars($card["history_hepatitis"] ?? "") ?>"></label>
        <label>Сифилис (1-да, 0-нет): <input type="text" name="history_syphilis" value="<?= htmlspecialchars($card["history_syphilis"] ?? "") ?>"></label>
        <label>COVID-19 (1-да, 0-нет): <input type="text" name="history_covid" value="<?= htmlspecialchars($card["history_covid"] ?? "") ?>"></label>
        <label>Осмотр на педикулез, чесотку (1-да,2-нет): <input type="text" name="pediculosis_check" value="<?= htmlspecialchars($card["pediculosis_check"] ?? "") ?>"></label>
        <label>Результат осмотра: <input type="text" name="pediculosis_result" value="<?= htmlspecialchars($card["pediculosis_result"] ?? "") ?>"></label>
        <label>Аллергические реакции: <textarea name="allergies"><?= htmlspecialchars($card["allergies"] ?? "") ?></textarea></label>
        <label>Трансфузии: <textarea name="transfusions"><?= htmlspecialchars($card["transfusions"] ?? "") ?></textarea></label>
        <label>Группа крови: <input type="text" name="blood_group" value="<?= htmlspecialchars($card["blood_group"] ?? "") ?>"></label>
        <label>Резус-фактор: <input type="text" name="rh_factor" value="<?= htmlspecialchars($card["rh_factor"] ?? "") ?>"></label>
        <label>Антиген Kell: <input type="text" name="kell_antigen" value="<?= htmlspecialchars($card["kell_antigen"] ?? "") ?>"></label>
        <label>Иные сведения о крови: <textarea name="blood_other"><?= htmlspecialchars($card["blood_other"] ?? "") ?></textarea></label>
    </div>

    <div class="card-section">
        <h3>4. Сведения о пациенте</h3>
        <label>Гражданство: <input type="text" name="citizenship" value="<?= htmlspecialchars($card["citizenship"] ?? "") ?>"></label>
        <label>Документ, удостоверяющий личность: <input type="text" name="identity_document" value="<?= htmlspecialchars($card["identity_document"] ?? "") ?>"></label>
        <label>Серия: <input type="text" name="identity_series" value="<?= htmlspecialchars($card["identity_series"] ?? "") ?>"></label>
        <label>Номер: <input type="text" name="identity_number" value="<?= htmlspecialchars($card["identity_number"] ?? "") ?>"></label>
        <label>Телефон: <input type="text" name="phone" value="<?= htmlspecialchars($card["phone"] ?? "") ?>"></label>
        <label>Email: <input type="text" name="email" value="<?= htmlspecialchars($card["email"] ?? "") ?>"></label>
        <label>Регистрация по месту жительства: <textarea name="reg_residence"><?= htmlspecialchars($card["reg_residence"] ?? "") ?></textarea></label>
        <label>Регистрация по месту пребывания: <textarea name="reg_stay"><?= htmlspecialchars($card["reg_stay"] ?? "") ?></textarea></label>
        <label>Местность (1-город,2-село): <input type="text" name="locality" value="<?= htmlspecialchars($card["locality"] ?? "") ?>"></label>
        <label>Семейное положение (1-брак,2-нет,3-неизвестно): <input type="text" name="marital_status" value="<?= htmlspecialchars($card["marital_status"] ?? "") ?>"></label>
        <label>Образование (1-7 по форме): <input type="text" name="education" value="<?= htmlspecialchars($card["education"] ?? "") ?>"></label>
        <label>Занятость (1-6 по форме): <input type="text" name="occupation" value="<?= htmlspecialchars($card["occupation"] ?? "") ?>"></label>
        <label>Для детей: <input type="text" name="children_status" value="<?= htmlspecialchars($card["children_status"] ?? "") ?>"></label>
        <label>Место работы/учебы: <textarea name="work_place"><?= htmlspecialchars($card["work_place"] ?? "") ?></textarea></label>
        <label>Должность: <input type="text" name="position" value="<?= htmlspecialchars($card["position"] ?? "") ?>"></label>
        <label>Группа инвалидности: <input type="text" name="disability_group" value="<?= htmlspecialchars($card["disability_group"] ?? "") ?>"></label>
        <label>Радиационное облучение (1-да,2-нет): <input type="text" name="radiation_exposure" value="<?= htmlspecialchars($card["radiation_exposure"] ?? "") ?>"></label>
        <label>Полис ОМС: <input type="text" name="oms_policy" value="<?= htmlspecialchars($card["oms_policy"] ?? "") ?>"></label>
        <label>Дата выдачи полиса: <input type="date" name="oms_issue_date" value="<?= htmlspecialchars($card["oms_issue_date"] ?? "") ?>"></label>
        <label>Страховая организация: <input type="text" name="insurance_org" value="<?= htmlspecialchars($card["insurance_org"] ?? "") ?>"></label>
        <label>СНИЛС: <input type="text" name="snils" value="<?= htmlspecialchars($card["snils"] ?? "") ?>"></label>
        <label>Основной вид оплаты (1-ОМС,2-бюджет,3-платно,4-ДМС,5-другое): <input type="text" name="payment_type" value="<?= htmlspecialchars($card["payment_type"] ?? "") ?>"></label>
    </div>

    <div class="card-section">
        <h3>5. Первичный осмотр</h3>
        <label>Дата и время осмотра: <input type="datetime-local" name="primary_exam_datetime" value="<?= !empty($card["primary_exam_datetime"]) ? date('Y-m-d\TH:i', strtotime($card["primary_exam_datetime"])) : "" ?>"></label>
        <label>Жалобы: <textarea name="primary_complaints"><?= htmlspecialchars($card["primary_complaints"] ?? "") ?></textarea></label>
        <label>Анамнез заболевания: <textarea name="primary_anamnesis_disease"><?= htmlspecialchars($card["primary_anamnesis_disease"] ?? "") ?></textarea></label>
        <label>Анамнез жизни: <textarea name="primary_anamnesis_life"><?= htmlspecialchars($card["primary_anamnesis_life"] ?? "") ?></textarea></label>
        <label>Сведения о листке нетрудоспособности: <textarea name="sick_leave_info"><?= htmlspecialchars($card["sick_leave_info"] ?? "") ?></textarea></label>
        <label>Физикальное исследование: <textarea name="primary_physical"><?= htmlspecialchars($card["primary_physical"] ?? "") ?></textarea></label>
        <label>Тяжесть состояния: <input type="text" name="primary_condition_severity" value="<?= htmlspecialchars($card["primary_condition_severity"] ?? "") ?>"></label>
        <label>Шкала Глазго (баллов): <input type="text" name="glasgow_scale" value="<?= htmlspecialchars($card["glasgow_scale"] ?? "") ?>"></label>
        <label>Кожные покровы: <textarea name="skin_assessment"><?= htmlspecialchars($card["skin_assessment"] ?? "") ?></textarea></label>
        <label>Отеки: <textarea name="edema"><?= htmlspecialchars($card["edema"] ?? "") ?></textarea></label>
        <label>Видимые слизистые: <textarea name="mucous_assessment"><?= htmlspecialchars($card["mucous_assessment"] ?? "") ?></textarea></label>
        <label>Подкожно-жировая клетчатка: <textarea name="subcutaneous_fat"><?= htmlspecialchars($card["subcutaneous_fat"] ?? "") ?></textarea></label>
        <label>Лимфатические узлы: <textarea name="lymph_nodes"><?= htmlspecialchars($card["lymph_nodes"] ?? "") ?></textarea></label>
        <label>Костно-мышечная система: <textarea name="musculoskeletal"><?= htmlspecialchars($card["musculoskeletal"] ?? "") ?></textarea></label>
        <label>Аускультация легких: <textarea name="lungs_auscultation"><?= htmlspecialchars($card["lungs_auscultation"] ?? "") ?></textarea></label>
        <label>Перкуссия и аускультация сердца: <textarea name="heart_percussion_auscultation"><?= htmlspecialchars($card["heart_percussion_auscultation"] ?? "") ?></textarea></label>
        <label>Пальпация брюшной полости: <textarea name="abdomen_palpation"><?= htmlspecialchars($card["abdomen_palpation"] ?? "") ?></textarea></label>
        <label>Селезенка: <textarea name="spleen"><?= htmlspecialchars($card["spleen"] ?? "") ?></textarea></label>
        <label>Стул и дефекация: <textarea name="stool"><?= htmlspecialchars($card["stool"] ?? "") ?></textarea></label>
        <label>Симптомы раздражения брюшины: <textarea name="peritoneum_symptoms"><?= htmlspecialchars($card["peritoneum_symptoms"] ?? "") ?></textarea></label>
        <label>Пальцевое ректальное исследование: <textarea name="rectal_exam"><?= htmlspecialchars($card["rectal_exam"] ?? "") ?></textarea></label>
        <label>Мочеполовая система: <textarea name="urogenital_exam"><?= htmlspecialchars($card["urogenital_exam"] ?? "") ?></textarea></label>
        <label>Мочеиспускание: <textarea name="urination"><?= htmlspecialchars($card["urination"] ?? "") ?></textarea></label>
        <label>Менингеальные симптомы: <textarea name="meningeal_symptoms"><?= htmlspecialchars($card["meningeal_symptoms"] ?? "") ?></textarea></label>
        <label>Температура (°C): <input type="text" name="temperature" value="<?= htmlspecialchars($card["temperature"] ?? "") ?>"></label>
        <label>ЧСС / пульс (уд/мин): <input type="text" name="heart_rate" value="<?= htmlspecialchars($card["heart_rate"] ?? "") ?>"></label>
        <label>Артериальное давление (мм.рт.ст.): <input type="text" name="blood_pressure" value="<?= htmlspecialchars($card["blood_pressure"] ?? "") ?>"></label>
        <label>Рост (см): <input type="text" name="height_cm" value="<?= htmlspecialchars($card["height_cm"] ?? "") ?>"></label>
        <label>Масса тела (кг): <input type="text" name="weight_kg" value="<?= htmlspecialchars($card["weight_kg"] ?? "") ?>"></label>
        <label>ЧДД (в мин): <input type="text" name="respiratory_rate" value="<?= htmlspecialchars($card["respiratory_rate"] ?? "") ?>"></label>
        <label>Сатурация (%): <input type="text" name="oxygen_saturation" value="<?= htmlspecialchars($card["oxygen_saturation"] ?? "") ?>"></label>
        <label>Иные сведения: <textarea name="primary_other"><?= htmlspecialchars($card["primary_other"] ?? "") ?></textarea></label>
        <label>Предварительный диагноз: <textarea name="primary_diagnosis"><?= htmlspecialchars($card["primary_diagnosis"] ?? "") ?></textarea></label>
        <label>Обоснование предварительного диагноза: <textarea name="primary_diagnosis_reason"><?= htmlspecialchars($card["primary_diagnosis_reason"] ?? "") ?></textarea></label>
        <label>Обоснование оказания помощи: <textarea name="primary_care_reason"><?= htmlspecialchars($card["primary_care_reason"] ?? "") ?></textarea></label>
        <label>Выполненные вмешательства: <textarea name="primary_interventions"><?= htmlspecialchars($card["primary_interventions"] ?? "") ?></textarea></label>
        <label>План обследования: <textarea name="primary_exam_plan"><?= htmlspecialchars($card["primary_exam_plan"] ?? "") ?></textarea></label>
        <label>План лечения: <textarea name="primary_treatment_plan"><?= htmlspecialchars($card["primary_treatment_plan"] ?? "") ?></textarea></label>
        <label>Назначения: <textarea name="primary_prescriptions"><?= htmlspecialchars($card["primary_prescriptions"] ?? "") ?></textarea></label>
        <label>Врач: <input type="text" name="primary_doctor" value="<?= htmlspecialchars($card["primary_doctor"] ?? "") ?>"></label>
        <label>Подпись врача: <input type="text" name="primary_doctor_signature" value="<?= htmlspecialchars($card["primary_doctor_signature"] ?? "") ?>"></label>
    </div>

    <div class="card-section">
        <h3>6. Осмотр лечащим врачом / специалистом</h3>
        <label>Дата и время: <input type="datetime-local" name="followup_exam_datetime" value="<?= !empty($card["followup_exam_datetime"]) ? date('Y-m-d\TH:i', strtotime($card["followup_exam_datetime"])) : "" ?>"></label>
        <label>Жалобы: <textarea name="followup_complaints"><?= htmlspecialchars($card["followup_complaints"] ?? "") ?></textarea></label>
        <label>Анамнез заболевания (дополнения): <textarea name="followup_anamnesis_disease"><?= htmlspecialchars($card["followup_anamnesis_disease"] ?? "") ?></textarea></label>
        <label>Анамнез жизни (дополнения): <textarea name="followup_anamnesis_life"><?= htmlspecialchars($card["followup_anamnesis_life"] ?? "") ?></textarea></label>
        <label>Физикальное исследование, локальный статус: <textarea name="followup_physical"><?= htmlspecialchars($card["followup_physical"] ?? "") ?></textarea></label>
        <label>Диагноз: <textarea name="followup_diagnosis"><?= htmlspecialchars($card["followup_diagnosis"] ?? "") ?></textarea></label>
        <label>Основное заболевание: <textarea name="followup_main_disease"><?= htmlspecialchars($card["followup_main_disease"] ?? "") ?></textarea></label>
        <label>Осложнения: <textarea name="followup_complications"><?= htmlspecialchars($card["followup_complications"] ?? "") ?></textarea></label>
        <label>Внешняя причина: <textarea name="followup_external_cause"><?= htmlspecialchars($card["followup_external_cause"] ?? "") ?></textarea></label>
        <label>Сопутствующие заболевания: <textarea name="followup_concomitant"><?= htmlspecialchars($card["followup_concomitant"] ?? "") ?></textarea></label>
        <label>Дополнительные сведения: <textarea name="followup_additional"><?= htmlspecialchars($card["followup_additional"] ?? "") ?></textarea></label>
        <label>Обоснование диагноза: <textarea name="followup_diagnosis_reason"><?= htmlspecialchars($card["followup_diagnosis_reason"] ?? "") ?></textarea></label>
        <label>Назначения: <textarea name="followup_prescriptions"><?= htmlspecialchars($card["followup_prescriptions"] ?? "") ?></textarea></label>
        <label>Выполненные вмешательства: <textarea name="followup_interventions"><?= htmlspecialchars($card["followup_interventions"] ?? "") ?></textarea></label>
        <label>План обследования (дополнения): <textarea name="followup_exam_plan"><?= htmlspecialchars($card["followup_exam_plan"] ?? "") ?></textarea></label>
        <label>План лечения (дополнения): <textarea name="followup_treatment_plan"><?= htmlspecialchars($card["followup_treatment_plan"] ?? "") ?></textarea></label>
        <label>Этапный эпикриз: <textarea name="followup_epicrisis"><?= htmlspecialchars($card["followup_epicrisis"] ?? "") ?></textarea></label>
        <label>Врач: <input type="text" name="followup_doctor" value="<?= htmlspecialchars($card["followup_doctor"] ?? "") ?>"></label>
        <label>Подпись: <input type="text" name="followup_doctor_signature" value="<?= htmlspecialchars($card["followup_doctor_signature"] ?? "") ?>"></label>
    </div>

    <div class="card-section">
        <h3>7. Исход госпитализации</h3>
        <label>Исход (1-выписан,2-в дневной,3-в стационар): <input type="text" name="outcome" value="<?= htmlspecialchars($card["outcome"] ?? "") ?>"></label>
        <label>Организация, куда переведен: <input type="text" name="outcome_org" value="<?= htmlspecialchars($card["outcome_org"] ?? "") ?>"></label>
        <label>Результат (1-выздоровление,2-улучшение,3-без перемен,4-ухудшение,5-умер): <input type="text" name="result" value="<?= htmlspecialchars($card["result"] ?? "") ?>"></label>
        <label>Умер в отделении: <input type="text" name="death_department" value="<?= htmlspecialchars($card["death_department"] ?? "") ?>"></label>
        <label>Дата и время смерти: <input type="datetime-local" name="death_datetime" value="<?= !empty($card["death_datetime"]) ? date('Y-m-d\TH:i', strtotime($card["death_datetime"])) : "" ?>"></label>
        <label>Умерла беременная (1-до 22 нед,2-после 22 нед): <input type="text" name="death_pregnant" value="<?= htmlspecialchars($card["death_pregnant"] ?? "") ?>"></label>
        <label>Листок нетрудоспособности №: <input type="text" name="sick_leave_number" value="<?= htmlspecialchars($card["sick_leave_number"] ?? "") ?>"></label>
        <label>Дата выдачи: <input type="date" name="sick_leave_date" value="<?= htmlspecialchars($card["sick_leave_date"] ?? "") ?>"></label>
        <label>Дубликат №: <input type="text" name="sick_leave_duplicate" value="<?= htmlspecialchars($card["sick_leave_duplicate"] ?? "") ?>"></label>
        <label>Освобождение с: <input type="date" name="sick_leave_from" value="<?= htmlspecialchars($card["sick_leave_from"] ?? "") ?>"></label>
        <label>по: <input type="date" name="sick_leave_to" value="<?= htmlspecialchars($card["sick_leave_to"] ?? "") ?>"></label>
        <label>Приступить к работе с: <input type="date" name="sick_leave_return" value="<?= htmlspecialchars($card["sick_leave_return"] ?? "") ?>"></label>
        <label>Иные сведения о листке: <textarea name="sick_leave_other"><?= htmlspecialchars($card["sick_leave_other"] ?? "") ?></textarea></label>
        <label>Направление на МСЭ: <input type="date" name="mse_referral_date" value="<?= htmlspecialchars($card["mse_referral_date"] ?? "") ?>"></label>
        <label>Сведения о лице для передачи информации: <textarea name="contact_person"><?= htmlspecialchars($card["contact_person"] ?? "") ?></textarea></label>
        <label>Дополнительные сведения о пациенте: <textarea name="additional_patient_info"><?= htmlspecialchars($card["additional_patient_info"] ?? "") ?></textarea></label>
        <label>Лечащий врач: <input type="text" name="attending_doctor" value="<?= htmlspecialchars($card["attending_doctor"] ?? "") ?>"></label>
        <label>Подпись лечащего врача: <input type="text" name="attending_doctor_signature" value="<?= htmlspecialchars($card["attending_doctor_signature"] ?? "") ?>"></label>
        <label>Заведующий отделением: <input type="text" name="head_of_department" value="<?= htmlspecialchars($card["head_of_department"] ?? "") ?>"></label>
        <label>Подпись заведующего: <input type="text" name="head_signature" value="<?= htmlspecialchars($card["head_signature"] ?? "") ?>"></label>
    </div>

    <button type="submit">Сохранить карту</button>
</form>
<p><a href="checkin.php">Назад к заселению</a></p>
</body>
</html>
