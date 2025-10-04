<?php
session_start();

// Part 1: بيانات البداية 
$products = [
    [
        "id" => 1,
        "name" => "كاميرا احترافية",
        "description" => "كاميرا عالية الجودة للتصوير.",
        "price" => 500,
        "category" => "إلكترونيات"
    ],
    [
        "id" => 2,
        "name" => "ميكروفون",
        "description" => "ميكروفون صوتي احترافي.",
        "price" => 150,
        "category" => "ملحقات"
    ]
];

// لعرض رسالة النجاح
$successMessage = "";
$errors = [];
$submittedData = [
    "name" => "",
    "description" => "",
    "price" => "",
    "category" => ""
];

// Part 2: معالجة النموذج 
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // نحفظ القيم المرسلة حتى لا تضيع عند الخطأ
    $submittedData["name"] = trim($_POST["name"]);
    $submittedData["description"] = trim($_POST["description"]);
    $submittedData["price"] = trim($_POST["price"]);
    $submittedData["category"] = trim($_POST["category"]);

    // التحقق من القيم
    if ($submittedData["name"] === "") {
        $errors["name"] = "الاسم مطلوب";
    }
    if ($submittedData["description"] === "") {
        $errors["description"] = "الوصف مطلوب";
    }
    if ($submittedData["price"] === "" || !is_numeric($submittedData["price"]) || $submittedData["price"] <= 0) {
        $errors["price"] = "أدخل سعرًا صالحًا";
    }
    if ($submittedData["category"] === "") {
        $errors["category"] = "اختر فئة";
    }

    // لو ما في أخطاء نضيف المنتج
    if (empty($errors)) {
        $newProduct = [
            "id" => count($products) + 1,
            "name" => htmlspecialchars($submittedData["name"]),
            "description" => htmlspecialchars($submittedData["description"]),
            "price" => (float)$submittedData["price"],
            "category" => htmlspecialchars($submittedData["category"])
        ];

        $products[] = $newProduct;
        $successMessage = "تمت إضافة المنتج بنجاح ";
        $submittedData = ["name"=>"","description"=>"","price"=>"","category"=>""];
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المنتجات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-4">

    <h2 class="text-center mb-4">إدارة المنتجات</h2>

    <!-- رسائل النجاح والخطأ -->
    <?php if ($successMessage): ?>
        <div class="alert alert-success"><?php echo $successMessage; ?></div>
    <?php elseif (!empty($errors)): ?>
        <div class="alert alert-danger">هناك أخطاء في البيانات، الرجاء التصحيح.</div>
    <?php endif; ?>

    <!-- جدول عرض المنتجات -->
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>الاسم</th>
            <th>الوصف</th>
            <th>السعر</th>
            <th>الفئة</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?php echo $product["id"]; ?></td>
                <td><?php echo $product["name"]; ?></td>
                <td><?php echo $product["description"]; ?></td>
                <td><?php echo $product["price"]; ?></td>
                <td><?php echo $product["category"]; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- نموذج إضافة منتج -->
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">إضافة منتج جديد</h5>
            <form method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label">اسم المنتج</label>
                    <input type="text" name="name" class="form-control <?php echo isset($errors["name"]) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($submittedData["name"]); ?>">
                    <div class="invalid-feedback"><?php echo $errors["name"] ?? ""; ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-control <?php echo isset($errors["description"]) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($submittedData["description"]); ?></textarea>
                    <div class="invalid-feedback"><?php echo $errors["description"] ?? ""; ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">السعر</label>
                    <input type="text" name="price" class="form-control <?php echo isset($errors["price"]) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($submittedData["price"]); ?>">
                    <div class="invalid-feedback"><?php echo $errors["price"] ?? ""; ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">الفئة</label>
                    <select name="category" class="form-select <?php echo isset($errors["category"]) ? 'is-invalid' : ''; ?>">
                        <option value="">-- اختر فئة --</option>
                        <option value="إلكترونيات" <?php if ($submittedData["category"]=="إلكترونيات") echo "selected"; ?>>إلكترونيات</option>
                        <option value="ملحقات" <?php if ($submittedData["category"]=="ملحقات") echo "selected"; ?>>ملحقات</option>
                        <option value="أخرى" <?php if ($submittedData["category"]=="أخرى") echo "selected"; ?>>أخرى</option>
                    </select>
                    <div class="invalid-feedback"><?php echo $errors["category"] ?? ""; ?></div>
                </div>

                <button type="submit" class="btn btn-success w-100">إضافة المنتج</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
