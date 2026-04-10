<?php 
$title = 'Создать заявку'; 
include 'header.php'; 

// Проверка авторизации
if (!$current_user) {
    header("Location: auth.php");
    exit();
}

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course = $_POST['course'];
    $start_date = $_POST['start_date'];
    $payment_method = $_POST['payment_method'];
    
    $sql = "INSERT INTO applications (user_id, course, start_date, payment, status) VALUES (?, ?, ?, ?, 'new')";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$current_user['id'], $course, $start_date, $payment_method])) {
        $_SESSION['success'] = "Заявка создана!";
        header("Location: dashboard.php");
        exit();
    }
}
?>

<style>
    .container {
        max-width: 600px;
        margin-top: 30px;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
</style>
    <div class="container">
        <h2 class="text-center mb-4">Создать заявку</h2>
        <form action="create.php" method="post">
            <div class="mb-3">
                <label for="course" class="form-label">Курс</label>
                <select class="form-select" id="course" name="course" required>
                    <option value="">Выберите курс</option>
                    <option value="1">Основы алгоритмизации и программирования</option>
                    <option value="2">Основы веб-дизайна</option>
                    <option value="3">Основы проектирования баз данных</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="start_date" class="form-label">Желаемая дата начала</label>
                <input type="date" class="form-control" id="start_date" name="start_date" required>
            </div>
            <div class="mb-3">
                <label for="payment_method" class="form-label">Способ оплаты</label>
                <select class="form-select" id="payment_method" name="payment_method" required>
                    <option value="">Выберите способ оплаты</option>
                    <option value="cash">Наличными</option>
                    <option value="transfer">Перевод по номеру телефона</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Отправить заявку</button>
        </form>
    </div>
<?php include 'footer.php'; ?>
</body>
</html>