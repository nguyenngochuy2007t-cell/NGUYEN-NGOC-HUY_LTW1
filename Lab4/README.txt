1. Phân biệt MySQL và phpMyAdmin:
- MySQL: Là một hệ quản trị cơ sở dữ liệu quan hệ (RDBMS), hoạt động dưới nền tảng server, dùng để lưu trữ và quản lý dữ liệu thông qua ngôn ngữ SQL.
- phpMyAdmin: Là một công cụ mã nguồn mở viết bằng PHP, cung cấp giao diện đồ họa (GUI) trên trình duyệt web để thao tác và quản lý cơ sở dữ liệu MySQL một cách trực quan, thay vì phải gõ lệnh trong màn hình console (terminal).

2. Phân biệt các cách kết nối cơ sở dữ liệu trong PHP:
- MySQLi thủ tục (Procedural): Dùng các hàm có tiền tố `mysqli_` (ví dụ: `mysqli_connect()`). Dễ học cho người mới, nhưng code khó quản lý.
- MySQLi hướng đối tượng (Object-Oriented): Dùng các class và object (ví dụ: `new mysqli()`). Code gọn gàng, tái sử dụng tốt, dễ bảo trì.
- PDO (PHP Data Objects): Hướng đối tượng, hỗ trợ kết nối tới nhiều loại CSDL khác nhau (MySQL, PostgreSQL, Oracle...), trong khi MySQLi chỉ hỗ trợ MySQL.
-> Trong Lab 5 này, chúng ta đang sử dụng cách: MySQLi hướng đối tượng (Object-Oriented) với đối tượng `new mysqli(...)`.

3. Phân biệt Database, Table, Record và Field:
- Database (Cơ sở dữ liệu): Là một tập hợp chứa toàn bộ dữ liệu của một ứng dụng/website.
- Table (Bảng): Nằm trong Database, dùng để phân loại dữ liệu theo từng chủ đề (vd: bảng students, bảng courses).
- Record (Bản ghi/Dòng): Là một hàng dữ liệu cụ thể trong bảng, đại diện cho một đối tượng (vd: 1 dòng thông tin của sinh viên Nguyễn Văn A).
- Field (Trường/Cột): Là thuộc tính của bảng (vd: id, fullname, gender...).

4. AUTO_INCREMENT và PRIMARY KEY:
- AUTO_INCREMENT: Tự động tăng giá trị của cột lên 1 mỗi khi có bản ghi mới được thêm vào. Giúp tạo ra các mã số duy nhất mà không cần tự nhập.
- PRIMARY KEY (Khóa chính): Là một hoặc nhiều cột dùng để định danh duy nhất một bản ghi trong bảng. Khóa chính không được phép trùng lặp và không được rỗng (NULL).

5. Phân biệt GET và POST:
- GET: Truyền dữ liệu qua URL, lộ thông tin, giới hạn dung lượng. Dùng để lấy/tìm kiếm dữ liệu.
- POST: Truyền dữ liệu ngầm trong HTTP body, bảo mật hơn, không giới hạn dung lượng. Dùng để thêm, sửa, xóa hoặc gửi dữ liệu nhạy cảm/file upload.

6. Tại sao cần Validate dữ liệu trước khi lưu vào CSDL?
- Để đảm bảo tính toàn vẹn và chính xác của dữ liệu (vd: tuổi phải là số, email đúng định dạng).
- Ngăn chặn lỗi khi lưu vào cơ sở dữ liệu (vd: thiếu trường bắt buộc NOT NULL).
- Ngăn chặn các cuộc tấn công bảo mật (như SQL Injection hay XSS).

7. SQL Injection là gì? Vì sao nên sử dụng Prepared Statement?
- SQL Injection: Là một kỹ thuật hack chèn các đoạn mã SQL độc hại vào input của người dùng để lừa hệ thống thực thi, nhằm đánh cắp, thay đổi hoặc xóa dữ liệu trong database.
- Prepared Statement: Dùng dấu `?` (placeholder) thay vì truyền trực tiếp biến vào chuỗi SQL. Nó giúp tách biệt hoàn toàn câu lệnh SQL và dữ liệu nhập vào, ngăn chặn triệt để lỗ hổng SQL Injection.

8. Tại sao câu lệnh UPDATE hoặc DELETE cần có mệnh đề WHERE?
- Nếu không có mệnh đề WHERE, câu lệnh sẽ áp dụng lên TOÀN BỘ CÁC DÒNG (Record) trong bảng. Bạn sẽ vô tình xóa hoặc thay đổi toàn bộ dữ liệu của bảng thay vì chỉ 1 dòng cụ thể.

9. Export, Import và Backup cơ sở dữ liệu dùng để làm gì?
- Export (Xuất): Xuất cấu trúc và dữ liệu từ Database ra một file (thường là file .sql).
- Import (Nhập): Nhập một file cơ sở dữ liệu (.sql) vào lại hệ quản trị CSDL để sử dụng.
- Backup (Sao lưu): Là quá trình Export định kỳ để lưu trữ dự phòng. Nếu hệ thống gặp sự cố mất dữ liệu, có thể dùng file Backup để Import và phục hồi lại (Restore).