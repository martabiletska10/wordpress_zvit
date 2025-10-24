<?php  get_header(); ?>

<main>
        <section class="hero">
        <img src="<?php echo get_template_directory_uri(); ?>build/photos/imeg1" alt="Фото">
            <div class="hero-content container">
                <h1 class="hero-text" lang="en">BECOME A FASTER CYCLIST</h1>
                <a href="#contact" class="signup-button" id="signup-but">Записатися</a>
            </div>
        </section>

        <section class="about" id="about">
            <div class="container">
                <h2 class="section-title">Про навчання</h2>
                <div class="features">
                    <article class="feature">
                        <img src="feature1.png" alt="Flexible schedule icon" class="feature-img">
                        <p class="feature-text">Сучасний інвентар - велосипеди, екіпірування, майданчики</p>
                    </article>
                    <article class="feature">
                        <img src="feature2.png" alt="Modern equipment icon" class="feature-img">
                        <p class="feature-text">Професійні тренери - досвідчені тренери з ліцензіями</p>
                    </article> 
                    <article class="feature">
                        <img src="feature3.png" alt="Professional coaches icon" class="feature-img">
                        <p class="feature-text">Гнучкий графік — ранкові та вечірні заняття</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="training" id="program">
            <div class="container">
                <h2 class="section-tit">Як проходить навчання</h2>
                <div class="training-modules">
                    <article class="module">
                        <span class="step-number">1</span>
                        <h3 class="module-title">Вступний модуль <br> (1 тиждень)</h3>
                        <ul>
                            <li>Визначення цілей: аматор, спорт, змагання</li>
                            <li>Оцінка фізичного стану</li>
                            <li>Ознайомлення з технікою безпеки та обладнанням</li>
                        </ul>
                    </article>
                    <article class="module">
                        <span class="step-number">2</span>
                        <h3 class="module-title">Технічна підготовка <br>(2–3 тижні)</h3>
                        <ul>
                            <li>Рух у групі, драфтінг, повороти</li>
                            <li>Відпрацювання правильного положення тіла</li>
                            <li>Навчання поведінці в міських та гірських умовах</li>
                            <li>Індивідуальні вправи на витривалість, спринт</li>
                        </ul>
                    </article>
                    <article class="module">
                        <span class="step-number">3</span>
                        <h3 class="module-title">Тактична підготовка <br>(1–2 тижні)</h3>
                        <ul>
                            <li>Робота в команді</li>
                            <li>Підготовка до гонок: розігрів, стратегія, фініш</li>
                            <li>Аналіз треків та погодних умов</li>
                            <li>Сценарії реальних ситуацій на трасі</li>
                        </ul>
                    </article>
                    <article class="module">
                        <span class="step-number">4</span>
                        <h3 class="module-title">Змагальний модуль <br>(опційно)</h3>
                        <ul>
                            <li>Підготовка до участі у перших заїздах</li>
                            <li>Супровід тренера</li>
                            <li>Отримання сертифікату школи</li>
                            <li>Розбір помилок після старту</li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section class="team">
            <div class="container">
                <h2 class="section-title">Команда, відгуки та історія успіху</h2>
                <p class="team-description">
                    Наша команда — серце SpeedCore. Ми віримо, що справжній успіх починається з натхненних людей. Наші
                    тренери — це досвідчені професіонали, чемпіони, наставники та друзі, які пройшли довгий шлях у
                    велоспорті й готові ділитися своїми знаннями.
                </p>
                <div class="coaches">
                    <article class="coach">
                        <img src="coach1.jpg" alt="Coach Михайло Миронович" class="coach-img">
                        <h3 class="coach-name">Михайло Миронович</h3>
                        <p class="coach-bio">
                            Досвідчений велотренер із Києва, який понад 8 років спеціалізується на інтенсивних
                            тренуваннях для розвитку витривалості та сили. Його підхід поєднує інтервальні навантаження,
                            функціональну підготовку та ментальну стійкість.
                        </p>
                    </article>
                    <article class="coach">
                        <img src="coach2.jpg" alt="Coach Дмитро Кожушко" class="coach-img">
                        <h3 class="coach-name">Дмитро Кожушко</h3>
                        <p class="coach-bio">
                            Харизматичний велотренер із Харкова з понад десятирічним досвідом у фітнесі. Його тренування
                            славляться енергією, мотивацією та точним балансом між навантаженням і технікою.
                        </p>
                    </article>
                </div>


                <h3 class="reviews-title">Відгуки наших учнів</h3>
                <div class="reviews swiper">
                    <div class="swiper-wrapper">
                        <article class="review swiper-slide">
                            <div class="reviews">
                                <article class="review">
                                    <img src="review4.png" alt="Photo of Надя Дацко" class="review-img">
                                    <p class="review-text">Надя Дацко, 16 років:<br>"Не мала спортивного минулого — а
                                        тепер із
                                        медаллю на першому старті!"</p>
                                </article>
                                <article class="review">
                                    <img src="review3.png" alt="Photo of Олег Папіж" class="review-img">
                                    <p class="review-text">Олег Папіж, 15 років:<br>"Отримав форму, впевненість і
                                        друзів. Тепер
                                        регулярно беру участь у марафонах."</p>
                                </article>
                                <article class="review">
                                    <img src="review2.png" alt="Photo of Олег Папіж" class="review-img">
                                    <p class="review-text">Олександра Гончарук, 16 років:<br>"Прийшла без досвіду — за
                                        три місяці
                                        стала призеркою міських перегонів!"</p>
                                </article>
                                <article class="review">
                                    <img src="review1.png" alt="Photo of Софія Білецька" class="review-img">
                                    <p class="review-text">Софія Білецька, 16 років:<br>"Тренери підтримували на кожному
                                        кроці.
                                        Тепер я вчуся у спортивному коледжі."</p>
                                </article>
                            </div>
                        </article>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>


        <section class="cta" id="contact">
            <div class="container">
                <h2 class="section-title">Запишіться на перше тренування вже сьогодні</h2>
                <form class="signup-form">
                    <div class="form-group">
                        <label for="name">Ім'я та прізвище <span class="required">*</span></label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Номер телефону <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email">
                    </div>
                    <div class="form-group">
                        <label for="comment">Коментар або запитання</label>
                        <textarea id="comment" name="comment"></textarea>
                    </div>
                    <button type="submit" class="submit-button">Надіслати заяву</button>
                </form>
            </div>
        </section>
    </main>

    <?php  get_footer(); ?>