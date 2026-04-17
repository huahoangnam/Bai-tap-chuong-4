<!DOCTYPE html>
<html>
<head>
    <title>Danh sách sinh viên</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Danh sách sinh viên</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Lớp</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody id="student-list">
        </tbody>
    </table>

    <script>
        fetch('/api/students')
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById('student-list');
                data.data.forEach(student => {
                    const row = tbody.insertRow();
                    row.insertCell(0).textContent = student.student_id;
                    row.insertCell(1).textContent = student.full_name;
                    row.insertCell(2).textContent = student.email;
                    row.insertCell(3).textContent = student.classroom?.class_name || 'Chưa có lớp';
                    row.insertCell(4).textContent = student.is_active ? 'Đang học' : 'Nghỉ học';
                });
            });
    </script>
</body>
</html>
<?php /**PATH D:\xampp\htdocs\Bai_tap_qlysv\resources\views/students.blade.php ENDPATH**/ ?>