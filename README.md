
<!-- PROJECT LOGO -->
<br />
<div align="center" id="readme-top">
  <h3 align="center">Dự án PHP1 - Website TMĐT tích hợp đăng nhập MXH</h3>
</div>



<!-- TABLE OF CONTENTS -->
<details>
  <summary>Nội dung</summary>
  <ol>
    <li>
      <a href="#about-the-project">Giới thiệu dự án</a>
      <ul>
        <li><a href="#built-with">Công nghệ</a></li>
      </ul>
    </li>
    <li>
      <a href="#getting-started">Setup dự án</a>
      <ul>
        <li><a href="#prerequisites">Bắt đầu</a></li>
        <li><a href="#installation">Cài đặt</a></li>
      </ul>
    </li>
    <li><a href="#license">License</a></li>
  </ol>
</details>



<!-- ABOUT THE PROJECT -->
## Website TMĐT tích hợp đăng nhập MXH


Dự án Website về đề tài TMĐT hiện đại và tiện lợi, cho phép người dùng trải nghiệm mua sắm trực tuyến một cách dễ dàng và an toàn.

### Tính năng nổi bật: Đăng nhập Mạng xã hội
Website có hỗ trợ đăng nhập bằng các tài khoản mạng xã hội phổ biến như Facebook, Google, giúp người dùng dễ dàng truy cập và sử dụng.

Thành viên:
* Hoàng Mến
* Trường Thịnh
* Nhựt Tiến
* Chí Hào
* Hữu Phúc
* Hoài Bão
* Quốc Khải

Giảng viên hướng dẫn: <a href="https://www.youtube.com/@ChiTHL">Cô Trần Hoàng Lệ Chi</a>
<br>
Mentor: Bùi Hữu Lộc


Hãy đọc `readme.md` để biết cách setup dự án nhé.

<p align="right">(<a href="#readme-top">Kéo lên trên</a>)</p>



### Công nghệ sử dụng

Đây là những công nghệ được sử dụng trong website.

* <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/php/php-original.svg" alt="php" width="40" height="40"/>
* <img src="https://sass-lang.com/assets/img/styleguide/seal-color.png" width="40" height="40">
* <img src="https://getcomposer.org/img/logo-composer-transparent4.png" width="40" height="40">
* <img src="https://getbootstrap.com/docs/5.3/assets/brand/bootstrap-logo-shadow.png" width="40" height="40"/>



<p align="right">(<a href="#readme-top">Kéo lên trên</a>)</p>



<!-- GETTING STARTED -->
## Setup dự án

Đây là phần hướng dẫn setup và chạy được dự án, hãy đọc kỹ để tránh bug nhé.

### Bắt đầu
_Lưu ý: Máy đã phải có sẵn Apache server như là Ampps hoặc XAMPP, PHP >= 7.4 Và MYSQL >= 5.7. Ngoài ra cần phải cài đặt composer theo đường link sau đây: https://getcomposer.org_


### Cài đặt

_Dưới đây sẽ là phần hướng dẫn cài đặt._

1. Truy cập vào đường link Repo
2. Mở terminal và chạy lệnh
   ```sh
   git clone https://github.com/HoangMen1902/Du-An-PHP1.git
   ```
3. Chạy composer
   ```sh
   composer i
   ```
4. Chạy npm
   ```sh
   npm i
   ```
5. Copy file `.env.example` và đổi tên thành `.env`, sau đó chỉnh thông tin lại (Tuỳ chỉnh), File mẫu:
   ```env
    DB_HOST="127.0.0.1"
    DB_NAME='websitebanhang'
    DB_USER='root'
    DB_PASSWORD='admin'
    APP_URL=http://localhost:8080/
   ```
   
7. Chạy web
   ```sh
   npm run web
   ```
8. Chạy CSS
   ```sh
   npm run styles
   ```
<p align="right">(<a href="#readme-top">Kéo lên trên</a>)</p>


<!-- LICENSE -->
## License

Distributed under the MIT License. See `LICENSE.txt` for more information.

<p align="right">(<a href="#readme-top">Kéo lên trên</a>)</p>



  