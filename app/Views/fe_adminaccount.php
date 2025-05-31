    <?= $this->extend("layout/adminbase") ?>
    <?= $this->section("content") ?>
        <link rel="icon" href="<?= base_url('public/css/images/web-logo.svg') ?>" type="image/svg">
        <?= view('fe_adminaccount_content') ?>
    <?= $this->endSection() ?>