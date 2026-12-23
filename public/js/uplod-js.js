document.addEventListener('DOMContentLoaded', function () {

    const curriculum = {
        10: [
            { name: 'فیزیک', chapters: ['1', '2', '3', '4', '5'] },
            { name: 'ریاضی', chapters: ['1', '2', '3', '4', '5'] },
            { name: 'هندسه', chapters: ['1', '2', '3', '4', '5'] },
            { name: 'الزامات محیط کار', chapters: ['پودمان ۱', 'پودمان ۲'] },
            { name: 'نگهداری سیستم‌های رایانه‌ای', chapters: ['پودمان ۱', 'پودمان ۲', 'پودمان ۳'] }
        ],

        11: [
            { name: 'فیزیک', chapters: ['1', '2', '3', '4', '5'] },
            { name: 'ریاضی', chapters: ['1', '2', '3', '4', '5'] },
            { name: 'هندسه', chapters: ['1', '2', '3', '4', '5'] },
            { name: 'الزامات محیط کار', chapters: ['پودمان ۱', 'پودمان ۲'] },
            { name: 'نگهداری سیستم‌های رایانه‌ای', chapters: ['پودمان ۱', 'پودمان ۲', 'پودمان ۳'] }
        ],

        12: [
            { name: 'فیزیک', chapters: ['1', '2', '3', '4', '5'] },
            { name: 'ریاضی', chapters: ['1', '2', '3', '4', '5'] },
            { name: 'هندسه', chapters: ['1', '2', '3', '4', '5'] },
            { name: 'الزامات محیط کار', chapters: ['پودمان ۱', 'پودمان ۲'] },
            { name: 'نگهداری سیستم‌های رایانه‌ای', chapters: ['پودمان ۱', 'پودمان ۲', 'پودمان ۳'] }
        ]
    };


    const grade = document.getElementById('grade');
    const lesson = document.getElementById('lesson');
    const chapter = document.getElementById('chapter');

    const contentType = document.getElementById('contentType');
    const fileSection = document.getElementById('fileSection');
    const videoSection = document.getElementById('videoSection');


    if (!grade || !lesson || !chapter || !contentType || !fileSection || !videoSection) {
        return;
    }


    function resetSelect(select, text) {

        select.innerHTML = '';

        const option = document.createElement('option');

        option.value = '';
        option.textContent = text;
        option.selected = true;
        option.disabled = true;

        select.appendChild(option);
    }


    grade.addEventListener('change', function () {

        resetSelect(lesson, 'درس را انتخاب کنید');
        resetSelect(chapter, 'ابتدا درس را انتخاب کنید');

        chapter.disabled = true;

        const lessons = curriculum[this.value] || [];

        lessons.forEach(function (item, index) {

            const option = document.createElement('option');

            option.value = index;
            option.textContent = item.name;

            lesson.appendChild(option);
        });

        lesson.disabled = lessons.length === 0;
    });


    lesson.addEventListener('change', function () {

        resetSelect(chapter, 'فصل را انتخاب کنید');

        const selectedLesson = curriculum[grade.value]?.[Number(this.value)];

        if (!selectedLesson) return;

        selectedLesson.chapters.forEach(function (item) {

            const option = document.createElement('option');

            option.value = item;
            option.textContent = item;

            chapter.appendChild(option);
        });

        chapter.disabled = false;
    });


    contentType.addEventListener('change', function () {

        const isVideo = this.value === 'video';

        fileSection.classList.toggle('d-none', isVideo);
        videoSection.classList.toggle('d-none', !isVideo);
    });

});
