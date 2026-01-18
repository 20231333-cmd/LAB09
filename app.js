$(document).ready(function () {
    loadStudents();
});

function loadStudents() {
    $.get(
        "index.php?action=api&type=list",
        function (res) {
            console.log(res); // 👈 BẮT BUỘC có để debug

            if (!res.success) {
                $("#student-body").html(
                    "<tr><td colspan='6'>Lỗi tải dữ liệu</td></tr>"
                );
                return;
            }

            let html = "";
            res.data.forEach((sv, i) => {
                html += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${sv.code}</td>
                        <td>${sv.full_name}</td>
                        <td>${sv.email}</td>
                        <td>${sv.dob ?? ""}</td>
                        <td>
                            <button>Xóa</button>
                        </td>
                    </tr>
                `;
            });

            $("#student-body").html(html);
        },
        "json"
    );
}
