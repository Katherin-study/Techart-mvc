
<div class="recent_news" style="background: url('/assets/images/<?php echo $latestNews['image']; ?>') center/cover no-repeat">
    <div class="recent_news_content container">
        <?php if ($latestNews): ?>
            <h1><?php echo $latestNews['title']; ?></h1>
            <p><?php echo $latestNews['announce']; ?></p>
        <?php endif; ?>
    </div>
</div>
<div class="news container">
    <h1>Новости</h1>
    <div class="news_columns">
        <?php if (!empty($allNews)): ?>
            <?php foreach ($allNews as $news): ?>
                <div class="news_content">
                    <p class="news_content_date">
                        <?php echo !empty($news['formatted_date']) ? $news['formatted_date'] : 'Дата не указана'; ?>
                    </p>
                    <div class="news_content_text">
                        <h2><?php echo $news['title']; ?></h2>
                        <p><?php echo $news['announce']; ?></p>
                    </div>
                    <a class="news_content_more" href="/news/<?php echo $news['id']; ?>/">
                        Подробнее
                    </a>
                </div>
            <?php endforeach;
        endif; ?>
    </div>
</div>
<div class="pagination container">
    <?php for ($i=1; $i<=$pagesCount; $i++):?>
        <a href="/news/page-<?php echo $i?>/" class="page <?php echo $i == $currentPage ? 'active' : '' ?>">
            <?php echo $i ?>
        </a>  
    <?php endfor; ?>
    <?php if ($currentPage<$pagesCount):?>
    <a href="/news/page-<?php echo $currentPage+1?>/" class="page page_next">
        →
    </a>
    <?php endif ?>
</div>