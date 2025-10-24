<footer class="footer">
        <div class="container">
            <h2 class="newsletter-title">Отримуйте анонси на пошту</h2>
            <form class="newsletter-form">
                <input type="email" name="newsletter-email" placeholder="Введіть свою ел. адресу" required>
                <button type="submit" class="subscribe-button">Підписатись</button>
            </form>
            <p class="newsletter-consent">
                Підписуючись на розсилку, я даю згоду на обробку своїх персональних даних відповідно до умов користувача
                на законних підставах
            </p>
            <p class="year">2025</p>
        </div>
    </footer>
    
    <div class="modal" id="signup-modal">
    <div class="modal-content">
        <span class="modal-close" id="modal-close">×</span>
        <h2>Запис на перше тренування</h2>
        <p>Залиште свої дані, і ми зв’яжемося з вами найближчим часом для підтвердження.</p>
        <form class="modal-form">
            <div class="form-group">
                <label for="modal-name">Ім’я та прізвище *</label>
                <input type="text" id="modal-name" name="name" required>
            </div>
            <div class="form-group">
                <label for="modal-phone">Телефон *</label>
                <input type="tel" id="modal-phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="modal-email">Email</label>
                <input type="email" id="modal-email" name="email">
            </div>
            <div class="form-group">
                <label for="modal-comment">Коментар або питання</label>
                <textarea id="modal-comment" name="comment"></textarea>
            </div>
            <button type="submit" class="submit-button">Надіслати</button>
        </form>
    </div>
</div>



    <script src="script.js"></script>
	<?php  wp_footer(); ?>
</body>

</html>