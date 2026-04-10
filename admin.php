<?php 
$title = 'Панель администратора'; 
include 'header.php'; 

if (!$current_user || $current_user['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

// Обновление статуса
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['application_id'])) {
    $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['application_id']]);
    $_SESSION['success'] = "Статус обновлен";
    header("Location: admin.php");
    exit();
}

// Получаем все заявки
$sql = "SELECT a.*, u.login, u.full_name 
        FROM applications a 
        JOIN users u ON a.user_id = u.id 
        ORDER BY a.created_at DESC";
$applications = $pdo->query($sql)->fetchAll();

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
        max-width: 1200px;
        margin-top: 30px;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
</style>
    <div class="container">
        <h2 class="text-center mb-4">Панель администратора</h2>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID заявки</th>
                        <th>Пользователь</th>
                        <th>Курс</th>
                        <th>Дата начала</th>
                        <th>Способ оплаты</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($applications as $app): ?>
                    <tr>
                        <td><?php echo $app['id']; ?></td>
                        <td><?php echo htmlspecialchars($app['full_name']); ?><br><small><?php echo $app['login']; ?></small></td>
                        <td><?php echo htmlspecialchars($app['course']); ?></td>
                        <td><?php echo date('d.m.Y', strtotime($app['start_date'])); ?></td>
                        <td><?php echo getPaymentText($app['payment']); ?></td>
                        <td><?php echo getStatusText($app['status']); ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                <select class="form-select form-select-sm" name="status" onchange="this.form.submit()">
                                    <option value="new" <?php echo $app['status'] == 'new' ? 'selected' : ''; ?>>Новая</option>
                                    <option value="in_progress" <?php echo $app['status'] == 'in_progress' ? 'selected' : ''; ?>>Идет обучение</option>
                                    <option value="completed" <?php echo $app['status'] == 'completed' ? 'selected' : ''; ?>>Обучение завершено</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php include 'footer.php'; ?>