<?php
// Подключаем конфигурацию
$config = require_once 'config/config.php';
?>
        </div>
    </main>
    
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Контакты</h3>
                    <p> Email: karakatica123@yandex.ru <?php echo $config['email']; ?></p>
                    <p> Телефон: 8 800 555 35 35 <?php echo $config['phone']; ?></p>
                    <p> Адрес: Ул. Пушкина дом Калотушкина <?php echo $config['address']; ?></p>
                </div>
                
                <div class="footer-section">
                    <h3>Разработчик</h3>
                    <p>Студент: Птухин Тимофей Игоревич <?php echo $config['developer']['name']; ?></p>
                    <p>Группа: РИ-240910 <?php echo $config['developer']['group']; ?></p>
                    <p>Дисциплина: PHP <?php echo $config['developer']['course']; ?></p>
                </div>
                
                <div class="footer-section">
                    <h3>График работы</h3>
                    <p>Пн-Пт: 9:00 - 18:00</p>
                    <p>Сб: 10:00 - 16:00</p>
                    <p>Вс: выходной</p>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; <?php echo $config['site']['year']; ?> <?php echo $config['site']['name']; ?>. Все права защищены.</p>
                <p>Лабораторная работа по PHP</p>
            </div>
        </div>
    </footer>
</body>
</html>