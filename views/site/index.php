<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'My Yii Application';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">ЖКХ777!</h1>


        <p><?= Html::a('В аккаунт', 'http://jkx777.com/index.php?r=account', ['class' => 'btn btn-lg btn-success']) ?></p>
    </div>

    <div class="body-content">

        <div class="row">
            <div class="col-lg-4">
                <h2>Heading</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias aperiam consectetur consequuntur corporis, cumque cupiditate dicta distinctio eaque et fugiat id impedit in iusto maxime minima optio, porro provident quos!</p>

                <p><a class="btn btn-outline-secondary" href="https://www.yiiframework.com/doc/guide/2.0/en">Yii Documentation &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>Heading</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Alias assumenda atque autem blanditiis cum deleniti distinctio dolore dolores earum exercitationem expedita inventore ipsa iusto labore, laborum magni nemo nisi sint.</p>

                <p><a class="btn btn-outline-secondary" href="https://www.yiiframework.com/extensions">Yii Extensions &raquo;</a></p>
            </div>
            <div class="col-lg-4">
                <h2>Heading</h2>

                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquam blanditiis, cumque dolor ea earum eius eligendi eum eveniet id incidunt minima molestias officia, quidem quos similique sint suscipit tempore ullam!</p>

                <p><a class="btn btn-outline-secondary" href="https://www.yiiframework.com/forum/">Yii Forum &raquo;</a></p>
            </div>
        </div>

    </div>
</div>
