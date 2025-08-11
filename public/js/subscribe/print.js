// Print function 

function printTable() {
    // جلب العنصر نفسه وليس فقط innerHTML
    const table = document.getElementById("tablePrint").cloneNode(true);

    // حذف عمود العمليات من النسخة المنسوخة فقط
    const rows = table.querySelectorAll("tr");
    rows.forEach(row => {
        if (row.cells.length > 0) {
            row.deleteCell(row.cells.length - 1); // حذف آخر عمود
        }
    });

    // فتح نافذة جديدة
    const printWindow = window.open("", "", "width=800,height=600");
    
    // كتابة هيكل الصفحة
    printWindow.document.write(`
        <html>
        <head>
            <title>Print Table</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid black; padding: 10px; text-align: left; }
            </style>
        </head>
        <body>
            <h2>Subscriber List</h2>
        </body>
        </html>
    `);

    printWindow.document.close(); // إنهاء الكتابة
    printWindow.onload = function () {
        // إدراج الجدول بعد تحميل الهيكل
        printWindow.document.body.appendChild(table);

        // بدء الطباعة
        printWindow.focus();
        printWindow.print();

    };
}