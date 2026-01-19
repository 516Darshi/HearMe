<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing</title>
    <link rel="stylesheet" href="price.css">
    <style>
  .back-button {
    position: fixed;
    top: 20px;
    left: 20px;
    padding: 5px 12px;
    font-size: 13px;
    background: linear-gradient(to right, #d9a7c7, #fffcdc); /* light purple gradient */
    border: none;
    border-radius: 8px;
    cursor: pointer;
    color: #333;
    box-shadow: 1px 1px 5px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
  }

  .back-button:hover {
    background: linear-gradient(to right, #cbaacb, #e0c3fc); /* darker on hover */
    transform: scale(1.05);
  }
</style>
</head>
<body>
<input type="button" value="Go back!" onclick="history.back()" class="back-button">
    <h1>Choose the plans</h1>
    <p>
     
    </p>

    <div class="pricing">
      <div class="plan popular">
        <span>Popular</span>
        <h2>Pro</h2>
        <div class="price">499/month</div>
        <ul class="features">
          <li><i class="fas fa-check-circle"></i> Unlimited Websites</li>
          
          <li><i class="fas fa-check-circle"></i> 512MB Space/website</li>
          <li><i class="fas fa-check-circle"></i> Continuous deployment</li>
          <li><i class="fas fa-check-circle"></i> Email Support</li>
        </ul>
        <a href="register_form.php"><button>Buy Now</button></a>
      </div>
      <div class="plan popular">
        <span>Most Popular</span>
        <h2>Ultra Pro</h2>
        <div class="price">1999/year</div>
        <ul class="features">
          <li><i class="fas fa-check-circle"></i> Unlimited Websites</li>
         
          <li><i class="fas fa-check-circle"></i> 612MB Space/website</li>
          <li><i class="fas fa-check-circle"></i> Continuous deployment</li>
          <li><i class="fas fa-check-circle"></i> Email Support</li>
        </ul>
        <a href="register_form.php"><button>Buy Now</button></a>
      </div>
    </div>
</body>
</html>