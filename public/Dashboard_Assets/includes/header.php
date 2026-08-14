<?php
$current = basename($_SERVER['PHP_SELF']);

$cat_open  = in_array($current, ['Add-category.php', 'categories.php']) ? 'open' : '';
$prod_open = in_array($current, ['Add-product.php', 'products.php'])   ? 'open' : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kallakar</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="Assets/css/style.css">
  <link rel="stylesheet" href="Assets/css/responsive.css">

</head>

<body>
  <div class="shell">

    <aside class="sidebar" id="sidebar">
      <div class="sidebar-brand">
        <div class="brand-mark">
          <svg viewBox="0 0 24 24">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
          </svg>
        </div>
        <span class="brand-name">Strea<span>mo</span></span>
      </div>

      <nav class="sidebar-nav">
        <div class="nav-group-label">Main</div>

        <a class="nav-link-custom" href="index.php">
          <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="nav-group-label" style="margin-top:10px">Catalog</div>
        <details class="nav-dropdown" <?php echo $cat_open; ?>>
          <summary>
            <i class="bi bi-bookmarks-fill nav-ic"></i> Genres

            <i class="bi bi-chevron-down chevron"></i>
          </summary>
          <div class="nav-sub">
            <a class="nav-sublink" href="Add-genre.php"><i class="bi bi-plus-circle"></i> Insert Genre</a>
            <a class="nav-sublink" href="genre.php"><i class="bi bi-arrow-down-circle"></i> Fetch Genre</a>
          </div>
        </details>
        <details class="nav-dropdown" <?php echo $cat_open; ?>>
          <summary>
            <i class="bi bi-bookmarks-fill nav-ic"></i> lanuages

            <i class="bi bi-chevron-down chevron"></i>
          </summary>
          <div class="nav-sub">
            <a class="nav-sublink" href="Add_lanuage.php"><i class="bi bi-plus-circle"></i> Insert Lanuage</a>
            <a class="nav-sublink" href="lanuages.php"><i class="bi bi-arrow-down-circle"></i> Fetch Lanuage</a>
          </div>
        </details>
        <details class="nav-dropdown" <?php echo $prod_open; ?>>
          <summary>
            <i class="bi bi-box-seam-fill nav-ic"></i> Music

            <i class="bi bi-chevron-down chevron"></i>
          </summary>
          <div class="nav-sub">
            <a class="nav-sublink" href="Add-music.php"><i class="bi bi-plus-circle"></i> Insert Music</a>
            <a class="nav-sublink <?php echo $current === 'music.php' ? 'active' : ''; ?>" href="music.php"><i class="bi bi-arrow-down-circle"></i> Fetch Music</a>
          </div>
        </details>
        <details class="nav-dropdown" <?php echo $prod_open; ?>>
          <summary>
            <i class="bi bi-box-seam-fill nav-ic"></i> Video

            <i class="bi bi-chevron-down chevron"></i>
          </summary>
          <div class="nav-sub">
            <a class="nav-sublink" href="Add-video.php"><i class="bi bi-plus-circle"></i> Insert Video</a>
            <a class="nav-sublink <?php echo $current === 'music.php' ? 'active' : ''; ?>" href="video.php"><i class="bi bi-arrow-down-circle"></i> Fetch Video</a>
          </div>
        </details>
        <details class="nav-dropdown" <?php echo $prod_open; ?>>
          <summary>
            <i class="bi bi-box-seam-fill nav-ic"></i> Album

            <i class="bi bi-chevron-down chevron"></i>
          </summary>
          <div class="nav-sub">
            <a class="nav-sublink" href="Add-album.php"><i class="bi bi-plus-circle"></i> Insert Album</a>
            <a class="nav-sublink <?php echo $current === 'album.php' ? 'active' : ''; ?>" href="video.php"><i class="bi bi-arrow-down-circle"></i> Fetch Album</a>
          </div>
        </details>
        <details class="nav-dropdown" <?php echo $prod_open; ?>>
          <summary>
            <i class="bi bi-box-seam-fill nav-ic"></i> Artist

            <i class="bi bi-chevron-down chevron"></i>
          </summary>
          <div class="nav-sub">
            <a class="nav-sublink" href="Add-artist.php"><i class="bi bi-plus-circle"></i> Insert Artist</a>
            <a class="nav-sublink <?php echo $current === 'artist.php' ? 'active' : ''; ?>" href="video.php"><i class="bi bi-arrow-down-circle"></i> Fetch Artist</a>
          </div>
        </details>
        <details class="nav-dropdown" <?php echo $prod_open; ?>>
          <summary>
            <i class="bi bi-box-seam-fill nav-ic"></i> User

            <i class="bi bi-chevron-down chevron"></i>
          </summary>
          <div class="nav-sub">
            <a class="nav-sublink" href="Add-user.php"><i class="bi bi-plus-circle"></i> Insert Users</a>
            <a class="nav-sublink <?php echo $current === 'user.php' ? 'active' : ''; ?>" href="video.php"><i class="bi bi-arrow-down-circle"></i> Fetch Users</a>
          </div>
        </details>
        <details class="nav-dropdown" <?php echo $prod_open; ?>>
          <summary>
            <i class="bi bi-box-seam-fill nav-ic"></i> Year

            <i class="bi bi-chevron-down chevron"></i>
          </summary>
          <div class="nav-sub">
            <a class="nav-sublink" href="Add-year.php"><i class="bi bi-plus-circle"></i> Insert Year</a>
            <a class="nav-sublink <?php echo $current === 'year.php' ? 'active' : ''; ?>" href="video.php"><i class="bi bi-arrow-down-circle"></i> Fetch Year</a>
          </div>
        </details>
        <details class="nav-dropdown" <?php echo $prod_open; ?>>
          <summary>
            <i class="bi bi-box-seam-fill nav-ic"></i> Rating

            <i class="bi bi-chevron-down chevron"></i>
          </summary>
          <div class="nav-sub">
            <a class="nav-sublink <?php echo $current === 'rating.php' ? 'active' : ''; ?>" href="video.php"><i class="bi bi-arrow-down-circle"></i> Fetch Rating</a>
          </div>
        </details>
        <details class="nav-dropdown" <?php echo $prod_open; ?>>
          <summary>
            <i class="bi bi-box-seam-fill nav-ic"></i> Review

            <i class="bi bi-chevron-down chevron"></i>
          </summary>
          <div class="nav-sub">
            <a class="nav-sublink <?php echo $current === 'review.php' ? 'active' : ''; ?>" href="video.php"><i class="bi bi-arrow-down-circle"></i> Fetch Review</a>
          </div>
        </details>
      </nav>

      <div class="sidebar-footer">
        <div class="user-row">
          <div class="user-avatar">A</div>
          <div class="user-meta">
            <div class="user-name">Admin User</div>
            <div class="user-email">admin@shopflow.io</div>
          </div>
        </div>
      </div>
    </aside>

    <div class="sidebar-overlay"></div>

    <div class="content">
      <header class="topbar">
        <div class="topbar-left">
          <button class="burger-btn"><i class="bi bi-list"></i></button>
          <div>
            <div class="page-title">Dashboard</div>
            <div class="breadcrumb-mini">
              <span>ShopFlow</span>
            </div>
          </div>
        </div>
        <div class="topbar-right">
          <div class="icon-btn">
            <i class="bi bi-bell"></i>
            <span class="notif-dot"></span>
          </div>
          <div id="chnage_theme" class="icon-btn"><i class="bi bi-sun-fill"></i></div>
          <div class="user-avatar">A</div>
        </div>
      </header>