<?php
// Массив с секциями конференции
$sections = [
    'Веб-технологии',
    'Базы данных',
    'Искусственный интеллект',
    'Кросс-платформенность',
    'Мобильная разработка'
];

// Обработка формы
$submitted = false;
$errors = [];
$formData = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'topic' => '',
    'section' => '',
    'newsletter' => false
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получение данных из формы
    $formData['name'] = trim($_POST['name'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['phone'] = trim($_POST['phone'] ?? '');
    $formData['topic'] = trim($_POST['topic'] ?? '');
    $formData['section'] = $_POST['section'] ?? '';
    $formData['newsletter'] = isset($_POST['newsletter']);
    
    // Валидация
    if (empty($formData['name'])) {
        $errors['name'] = 'Поле ФИО обязательно для заполнения';
    }
    
    if (empty($formData['email'])) {
        $errors['email'] = 'Поле Email обязательно для заполнения';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введите корректный email адрес';
    }
    
    if (empty($formData['topic'])) {
        $errors['topic'] = 'Поле Тема доклада обязательно для заполнения';
    }
    
    if (empty($formData['section']) || $formData['section'] === 'Выберите секцию') {
        $errors['section'] = 'Выберите секцию';
    }
    
    // Если ошибок нет, форма считается успешно отправленной
    if (empty($errors)) {
        $submitted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подача заявки на конференцию</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .required {
            color: red;
        }
        .checkbox-group {
            margin: 20px 0;
        }
        .checkbox-group label {
            display: inline;
            font-weight: normal;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
        .application-card {
            background-color: #f9f9f9;
            border-left: 4px solid #4CAF50;
            padding: 15px;
            margin-top: 20px;
            border-radius: 4px;
        }
        .application-card h3 {
            margin-top: 0;
            color: #333;
        }
        .application-field {
            margin-bottom: 8px;
        }
        .field-name {
            font-weight: bold;
        }
        .success-message {
            color: #4CAF50;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Подача заявки на конференцию</h1>
        
        <?php if ($submitted): ?>
            <div class="success-message">Заявка успешно отправлена!</div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">ФИО<span class="required">*</span>:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($formData['name']); ?>">
                <?php if (isset($errors['name'])): ?>
                    <div class="error"><?php echo $errors['name']; ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="email">Email<span class="required">*</span>:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($formData['email']); ?>">
                <?php if (isset($errors['email'])): ?>
                    <div class="error"><?php echo $errors['email']; ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="phone">Телефон:</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($formData['phone']); ?>" placeholder="+7 (000) 000-00-00">
            </div>
            
            <div class="form-group">
                <label for="topic">Тема доклада<span class="required">*</span>:</label>
                <input type="text" id="topic" name="topic" value="<?php echo htmlspecialchars($formData['topic']); ?>">
                <?php if (isset($errors['topic'])): ?>
                    <div class="error"><?php echo $errors['topic']; ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="section">Выберите секцию<span class="required">*</span>:</label>
                <select id="section" name="section">
                    <option value="Выберите секцию">Выберите секцию</option>
                    <?php foreach ($sections as $section): ?>
                        <option value="<?php echo $section; ?>" <?php echo ($formData['section'] === $section) ? 'selected' : ''; ?>>
                            <?php echo $section; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['section'])): ?>
                    <div class="error"><?php echo $errors['section']; ?></div>
                <?php endif; ?>
            </div>
            
            <div class="checkbox-group">
                <input type="checkbox" id="newsletter" name="newsletter" value="1" <?php echo $formData['newsletter'] ? 'checked' : ''; ?>>
                <label for="newsletter">Хочу получать новости о конференции</label>
            </div>
            
            <button type="submit">Отправить заявку</button>
        </form>
        
        <?php if ($submitted): ?>
            <div class="application-card">
                <h3>Ваша заявка:</h3>
                <div class="application-field">
                    <span class="field-name">ФИО:</span> <?php echo htmlspecialchars($formData['name']); ?>
                </div>
                <div class="application-field">
                    <span class="field-name">Email:</span> <?php echo htmlspecialchars($formData['email']); ?>
                </div>
                <div class="application-field">
                    <span class="field-name">Телефон:</span> <?php echo !empty($formData['phone']) ? htmlspecialchars($formData['phone']) : 'Не указан'; ?>
                </div>
                <div class="application-field">
                    <span class="field-name">Тема доклада:</span> <?php echo htmlspecialchars($formData['topic']); ?>
                </div>
                <div class="application-field">
                    <span class="field-name">Секция:</span> <?php echo htmlspecialchars($formData['section']); ?>
                </div>
                <div class="application-field">
                    <span class="field-name">Рассылка:</span> <?php echo $formData['newsletter'] ? 'Да' : 'Нет'; ?>
                </div>
                <div class="application-field">
                    <span class="field-name">Время подачи:</span> <?php echo date('Y-m-d H:i:s'); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
