<div class="bread_crumbs container">
    <a href="/">Главная / </a> <a href="/news/"> Новости /</a> <?php echo $news['title']?>
</div>
<h1 class="news_title container">
    <?php echo $news['title']?>
</h1>
<div class="news container">
    <div class="news_columns">
        <div class="news_content">
            <p class="news_content_date">
                <?php echo $news['formatted_date']?>
            </p>
            <div class="news_content_text">
                <h2>
                    <?php echo $news['announce']?>
                </h2>
                <?php echo $news['content']?>
            </div>
            <a class="news_content_back" href="/news/">
                Назад к новостям
            </a>
        </div>
        <div class="news_image">
            <img src="/assets/images/<?php echo $news['image']?>" alt="News image">
        </div>
    </div>
</div>
