1. Mục đích của Function trong PHP:
- Gom nhóm các đoạn mã có cùng chức năng để tái sử dụng nhiều lần, tránh lặp lại code, giúp chương trình gọn gàng và dễ bảo trì.

2. Các Function đã sử dụng trong bài thực hành:
- Hàm tự định nghĩa: formatPrice(), getTotalQuantity(), getTotalPrice(), showProductTable().
- Hàm có sẵn của PHP: number_format(), count(), round().

3. Các loại Function trong PHP:
- Hàm có sẵn (Built-in Function)
- Hàm do người dùng tự định nghĩa (User-defined Function)
- Hàm ẩn danh (Anonymous Function / Closure)
- Hàm mũi tên (Arrow Function)
- Chưa áp dụng trong bài: Hàm ẩn danh và Hàm mũi tên.

4. Parameters (tham số) trong Function:
- Các dạng tham số:
  + Tham số bắt buộc (Mandatory Parameters)
  + Tham số mặc định (Default Parameters)
  + Truyền tham trị (Pass by Value)
  + Truyền tham chiếu (Pass by Reference)
  + Tham số biến đổi (Variadic Parameters)
- Dạng đã sử dụng trong bài: Tham số bắt buộc ($products), Tham số mặc định ($currency = "đ", $decimals = 0), Truyền tham trị.
- Dạng chưa áp dụng: Truyền tham chiếu và Tham số biến đổi.

--------------------------------------------------------------------------------------------------------------------------------

1. Khi nào nên dùng Function, khi nào nên dùng Class và Object:
- Function: Khi cần thực hiện tính toán hoặc xử lý đơn giản, độc lập, không gắn với dữ liệu cụ thể (ví dụ: formatPrice, getTotalQuantity).
- Class và Object: Khi cần quản lý dữ liệu phức tạp có nhiều thuộc tính đi kèm với hành vi xử lý (ví dụ: Sinh viên gồm Mã SV, Họ tên, Điểm thành phần, kèm theo tính ĐTB, Xếp loại, Học bổng).

2. Ý nghĩa của từ khóa $this:
- Từ khóa $this đại diện cho chính đối tượng (instance) hiện tại đang làm việc bên trong lớp.

3. Ý nghĩa của toán tử mũi tên (->):
- Toán tử -> dùng để truy cập thuộc tính (property) hoặc gọi phương thức (method) của đối tượng.

4. Lợi ích của việc tái sử dụng phương thức (Method Reuse):
- Tránh viết lặp code. Khi cần sửa đổi logic xử lý (như cách tính ĐTB hay Xếp loại), chỉ cần chỉnh sửa tại phương thức trong Class thì tất cả các đối tượng sẽ tự động cập nhật theo.
----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------


1. Cập nhật và quan sát biến $fullname:
Khi chạy form-get.php và gửi form với phương thức GET, dữ liệu nhập vào được truyền qua thanh địa chỉ URL dưới dạng chuỗi truy vấn (ví dụ ?fullname=Nguyễn+Văn+A&birthyear=20...). Trong PHP, biến $fullname = $_GET['fullname'] lấy chính xác giá trị người dùng đã nhập trên URL và hiển thị lại ra trang web.

2. Kết quả chạy chương trình:
- Với phương thức GET (form-get.php): Dữ liệu lấy từ $_GET hiển thị đúng trong bảng kết quả bên dưới form, đồng thời toàn bộ tham số xuất hiện trên thanh địa chỉ URL.
- Với phương thức POST (form-post.php): Dữ liệu gửi ngầm trong HTTP Request body, không hiển thị trên URL. Khi tích hợp kiểm tra dữ liệu (validation), nếu để trống hoặc nhập sai định dạng thì mảng $errors sẽ lưu các câu thông báo lỗi và hiển thị cảnh báo; nếu nhập hợp lệ thì hiển thị thông tin sinh viên.

3. Sự khác nhau giữa phương thức GET và POST:
- Cách gửi dữ liệu: GET gửi dữ liệu đính kèm trên thanh địa chỉ URL (query string); POST gửi dữ liệu ngầm bên trong phần thân (body) của yêu cầu HTTP.
- Hiển thị trên URL: GET hiển thị rõ toàn bộ dữ liệu trên URL; POST hoàn toàn không hiển thị trên URL.
- Trường hợp sử dụng: GET nên dùng khi tìm kiếm, lọc dữ liệu, phân trang hoặc khi cần chia sẻ liên kết; POST nên dùng khi gửi dữ liệu nhạy cảm (mật khẩu, thông tin cá nhân), đăng nhập, đăng ký hoặc tải tệp tin (upload file) lên máy chủ.
-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
PHÂN BIỆT CÁC LỆNH NHÚNG FILE TRONG PHP (INCLUDE, REQUIRE, INCLUDE_ONCE, REQUIRE_ONCE)

1. include:
- Nếu thiếu file: PHP phát cảnh báo Warning, chương trình VẪN TIẾP TỤC CHẠY các đoạn mã phía dưới.
- Minh chứng hình ảnh: assets/images/test_include.png

2. require:
- Nếu thiếu file: PHP báo lỗi nghiêm trọng Fatal Error và DỪNG CHƯƠNG TRÌNH ngay lập tức.
- Minh chứng hình ảnh: assets/images/test_require.png

3. include_once:
- Giống include, nhưng kiểm tra nếu file đã được nhúng trước đó thì BỎ QUA không nhúng lại.
- Minh chứng hình ảnh: assets/images/test_include_once.png

4. require_once:
- Giống require, nhưng kiểm tra nếu file đã được nhúng trước đó thì BỎ QUA không nhúng lại.
- Minh chứng hình ảnh: assets/images/test_require_once.png

KẾT LUẬN:
- Dùng require / require_once cho các file bắt buộc phải có (như header, footer, config, class).
- Dùng _once để tránh lỗi trùng lặp khi khai báo hàm hoặc lớp.
