<?php 
$title = 'Мои заявки'; 
include 'header.php'; 

if (!$current_user) {
    header("Location: auth.php");
    exit();
}

// Получаем заявки пользователя
$stmt = $pdo->prepare("SELECT * FROM applications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$current_user['id']]);
$applications = $stmt->fetchAll();

// Функции для отображения
function getStatusText($status) {
    $statuses = ['new' => 'Новая', 'in_progress' => 'Идет обучение', 'completed' => 'Обучение завершено'];
    return $statuses[$status] ?? $status;
}

function getPaymentText($payment) {
    $payments = ['cash' => 'Наличными', 'transfer' => 'Перевод по номеру телефона'];
    return $payments[$payment] ?? $payment;
}
?>

<style>
    .container {
        max-width: 1000px;
        margin-top: 30px;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
</style>
    <div class="container">
        <h2 class="text-center mb-4">Мои заявки</h2>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Курс</th>
                        <th>Дата начала</th>
                        <th>Способ оплаты</th>
                        <th>Статус</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($applications as $app): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($app['course']); ?></td>
                        <td><?php echo date('d.m.Y', strtotime($app['start_date'])); ?></td>
                        <td><?php echo getPaymentText($app['payment']); ?></td>
                        <td><?php echo getStatusText($app['status']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php include 'footer.php'; ?>