<?php  
$navLinks = [
  "📊 Dashboard" =>'/pos/dashboard', 
  "📂 Categories" => "/pos/categories", 
  "📦 Products" => "/pos/products", 
  "⬆ Stock In" => "/pos/stockin", 
  "🛍 POS / Sales" => "/pos/sales", 
  "🧾 Sales History" => "/pos/sales-history", 
  "📈 Reports" => "/pos/reports", 
  
];

  $currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

  // strip base path
  $basePath = '/swift_inventory';
  if (strpos($currentUri, $basePath) === 0) {
      $currentUri = substr($currentUri, strlen($basePath));
  }
  if ($currentUri === '') {
      $currentUri = '/';
  }

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= isset($pageTitle) ? $pageTitle : "POS Sale" ?></title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

body{

    background:#f5f6fa;

}


.sidebar{

    height:100vh;
    width:250px;
    background:#212529;
    position:fixed;
    color:white;

}


.sidebar a{

    display:block;
    padding:12px 20px;
    color:#ddd;
    text-decoration:none;

}


.sidebar a:hover{

    background:#0d6efd;

}



.content{

    margin-left:250px;
    padding:25px;

}



.card{

    border:none;
    border-radius:15px;

}



.product-card{

    cursor:pointer;
    transition:.2s;

}


.product-card:hover{

    transform:translateY(-5px);

}



.product-img{

    height:100px;
    background:#eee;

}



.cart{

    height:500px;
    overflow-y:auto;

}



.total-box{

    background:#0d6efd;
    color:white;
    border-radius:15px;

}

.main-card{
    border:none;
    border-radius:15px;
}

.summary-card{
    background:#0d6efd;
    color:white;
    border-radius:15px;
}

.summary-card{
    padding:20px;

border-radius:15px;

}


.form-control,
.form-select{
    border-radius:10px;
}

.btn{
    border-radius:5px;
}

.report-card{
    padding:20px;
}


</style>

</head>


<body>


<!-- SIDEBAR -->

<div class="sidebar">


<h4 class="text-center py-4">

🛒 My POS

</h4>

     <?php foreach($navLinks as $label => $url):
    $linkPath = parse_url($url, PHP_URL_PATH);
    $linkPath = str_replace($basePath, '', $linkPath)
    
    ?>
    <li class="nav-item">
        <a class="nav-link <?= $currentUri === $linkPath? 'active': '' ?>?>" href="<?= htmlspecialchars($url) ?>"><?= htmlspecialchars($label) ?></a>
    </li>
    <?php endforeach?>
</div>




<div class="content">


