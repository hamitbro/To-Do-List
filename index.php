<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Todo List</title>
    <style>
        /* Общие настройки */
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e1e2f, #2d3436);
            padding: 20px;
        }

        /* Контейнер */
        .todo {
            width: 100%;
            max-width: 450px;
        }

        .todo__box {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .todo__title {
            color: #fff;
            font-weight: 600;
            text-align: center;
            font-size: 28px;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        /* Поле ввода и кнопка */
        .todo__row {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 5px;
            margin-bottom: 25px;
            transition: 0.3s;
            border: 1px solid transparent;
        }

        .todo__row:focus-within {
            border-color: #0bd529;
            background: rgba(255, 255, 255, 0.15);
        }

        .todo__input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            padding: 12px 15px;
            font-size: 16px;
            color: #fff;
        }

        .todo__input::placeholder {
            color: #aaa;
        }

        .todo__btn {
            border: none;
            outline: none;
            padding: 12px 25px;
            background: #0bd529;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(11, 213, 41, 0.3);
        }

        .todo__btn:hover {
            background: #09b822;
            transform: translateY(-2px);
        }

        .todo__btn:active {
            transform: translateY(0);
        }

        /* Список задач */
        .todo__list {
            list-style: none;
        }

        .todo__list li {
            position: relative;
            background: rgba(255, 255, 255, 0.03);
            margin-bottom: 12px;
            padding: 14px 50px 14px 50px;
            border-radius: 12px;
            color: #eee;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            word-wrap: break-word;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .todo__list li:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(5px);
        }

        /* Кастомный чекбокс */
        .todo__list li::before {
            content: '';
            position: absolute;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 2px solid #0bd529;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            transition: 0.3s;
        }

        /* Состояние выполненной задачи */
        .todo__list li.checked {
            color: #888;
            text-decoration: line-through;
            background: rgba(255, 255, 255, 0.01);
        }

        .todo__list li.checked::before {
            background-color: #0bd529;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3E%3Cpath d='M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z'/%3E%3C/svg%3E");
            background-size: 16px;
            background-repeat: no-repeat;
            background-position: center;
        }

        /* Кнопка удаления */
        .todo__list li span {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            color: #ff4d4d;
            font-size: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: 0.2s;
        }

        .todo__list li span:hover {
            background: rgba(255, 77, 77, 0.1);
            color: #ff3333;
        }
        /* --- АДАПТАЦИЯ (Мобилдик телефондор үчүн) --- */
@media (max-width: 480px) {
    body {
        padding: 10px; /* Экрандын четтерине жабышпоо үчүн */
        align-items: flex-start; /* Телефондо өйдөдөн баштап тизилсин */
        padding-top: 30px;
    }

    .todo {
        max-width: 100%; /* Контейнер экрандын толук туурасын алат */
    }

    .todo__box {
        padding: 25px 20px; /* Ички боштуктарды кичирейтүү */
        border-radius: 20px; /* Бурчтарын жумшартуу */
    }

    .todo__title {
        font-size: 22px; /* Теманы кичирейтүү */
        margin-bottom: 20px;
    }

    .todo__row {
        flex-direction: column; /* Инпут менен баскычты биринин астына бирин коюу */
        background: transparent; /* Түндү алып салуу */
        border: none;
        gap: 10px;
    }

    .todo__row:focus-within {
        background: transparent;
        border: none;
    }

    .todo__input {
        width: 100%;
        background: rgba(255, 255, 255, 0.1); /* Инпутка өзүнчө фон берүү */
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 14px;
    }

    .todo__btn {
        width: 100%; /* Баскыч толук туурасы менен */
        padding: 14px;
        font-size: 16px;
    }

    .todo__list li {
        font-size: 14px; /* Текстти кичине кичирейтүү */
        padding: 12px 45px 12px 45px;
        margin-bottom: 8px;
    }

    .todo__list li::before {
        width: 18px; /* Чекбоксту кичирейтүү */
        height: 18px;
        left: 12px;
    }

    .todo__list li span {
        width: 28px;
        height: 28px;
        font-size: 20px;
    }
}
    </style>
</head>
<body>
    <div class="todo">
        <div class="todo__box">
            <h2 class="todo__title">Список задач</h2>
            <div class="todo__row">
                <input class="todo__input" type="text" placeholder="Напишите вашу задачу">
                <button class="todo__btn">Добавить</button>
            </div>
            <ul class="todo__list">
                </ul>
        </div>
    </div>

    <script>
        const todoInput = document.querySelector('.todo__input');
        const todobtn = document.querySelector('.todo__btn');
        const todolist = document.querySelector('.todo__list');

        // 1. Функция добавления задачи
        function addTask() {
            if (todoInput.value === '') {
                alert('Нужно ввести текст');
            } else {
                let li = document.createElement('li');
                li.innerHTML = todoInput.value;
                
                // Создаем кнопку удаления (крестик)
                let span = document.createElement('span');
                span.innerHTML = '\u00D7'; 
                li.appendChild(span);

                todolist.appendChild(li);
            }

            // Очищаем поле ввода
            todoInput.value = '';
            // Сохраняем данные
            saveData();
        }

        // Обработчик события для кнопки "Добавить"
        todobtn.addEventListener('click', function() {
            addTask();
        });

        // Поддержка клавиши Enter для удобства
        todoInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                addTask();
            }
        });

        // 2. Функция обработки кликов (Пометка как выполнено И Удаление)
        todolist.addEventListener('click', function(e) {
            if (e.target.tagName === 'LI') {
                e.target.classList.toggle('checked');
                saveData();
            } else if (e.target.tagName === 'SPAN') {
                e.target.parentElement.remove();
                saveData();
            }
        });

        // 3. Функции сохранения и отображения данных
        function saveData() {
            localStorage.setItem('data', todolist.innerHTML);
        }

        function showList() {
            const savedData = localStorage.getItem('data');
            if (savedData) {
                todolist.innerHTML = savedData;
            }
        }
        
        showList(); 
    </script>
</body>
</html>