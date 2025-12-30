<?php
function pageHeader($title, $icon = "bx bx-info-circle", $breadcrumb_link = "index.php") {
    ?>
    <div class="page-header card">
        <div class="d-flex justify-content-between align-items-center">
            <!-- Left side: Icon + Title -->
            <div>
                <h5 class="text-primary p-2">
                    <i class="<?= $icon ?> fs-5"></i> <?= htmlspecialchars($title) ?>
                </h5>
            </div>
            <!-- Right side: Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?= $breadcrumb_link ?>"><i class="bx bxs-home"></i></a>
                    </li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">
                        <?= htmlspecialchars($title) ?>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
<?php } ?>
