<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" type="image" href="<?= base_url('assets/public/'); ?>assets/images/logo.png">
  <title><?= $title ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #0f172a;
      --accent: #d97706;
      --bg: #fefcf9;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg);
      color: var(--primary);
    }

    .article-wrapper {
      max-width: 1000px;
      margin: 70px auto;
      padding: 40px;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
      transition: all 0.3s ease-in-out;
    }

    .article-wrapper:hover {
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
    }

    .article-image {
      width: 100%;
      height: 280px;
      border-radius: 12px;
      margin-bottom: 30px;
      object-fit: cover;
      object-position: center;
    }

    .article-title {
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem;
      color: var(--primary);
      margin-bottom: 10px;
    }

    .article-meta {
      font-size: 0.95rem;
      color: #666;
      margin-bottom: 30px;
    }

    .article-content {
      display: flex;
      gap: 30px;
      align-items: flex-start;
      flex-wrap: wrap;
    }

    .article-content .side-image {
      flex: 1;
      min-width: 250px;
    }

    .article-content .side-image img {
      width: 100%;
      border-radius: 12px;
      object-fit: cover;
    }

    .article-content .text {
  flex: 2;
  min-width: 250px;
  overflow: hidden;
  word-wrap: break-word;
  max-width: 100%;
}

    .article-content p {
      line-height: 1.9;
      margin-bottom: 20px;
      font-size: 1.05rem;
    }

    .article-content p::first-letter {
      font-size: 140%;
      font-weight: bold;
      color: var(--accent);
    }

    .back-button {
      margin-top: 40px;
    }

    .back-button a {
      display: inline-block;
      padding: 10px 20px;
      background-color: var(--primary);
      color: white;
      border-radius: 8px;
      text-decoration: none;
      font-size: 0.95rem;
      transition: background 0.3s ease;
    }

    .back-button a:hover {
      background-color: #1e293b;
    }

    footer {
      text-align: center;
      padding: 30px 10px;
      font-size: 0.9rem;
      color: #888;
      margin-top: 80px;
    }

    @media (max-width: 768px) {
      .article-wrapper {
        padding: 20px;
      }

      .article-title {
        font-size: 1.8rem;
      }

      .article-content {
        flex-direction: column;
      }

      .article-content .side-image {
        margin-bottom: 20px;
      }
    }
  </style>
</head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-EZXZHDFR7C"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-EZXZHDFR7C');
</script>
<body>
  <?= $content ?>
</body>
</html>