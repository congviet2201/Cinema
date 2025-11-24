<?php
// File: CinemaClasses.php

// --- 1. LỚP CHA TRỪU TƯỢNG (ABSTRACTION) ---
abstract class CinemaShowtime
{
    // [ENCAPSULATION] Thuộc tính protected
    protected $movieName;       // Tên phim
    protected $startTime;       // Giờ chiếu
    protected $baseTicketPrice; // Giá vé gốc
    protected $seatsAvailable;  // Số ghế còn lại

    public function __construct($movieName, $startTime, $baseTicketPrice, $seatsAvailable)
    {
        $this->movieName = $movieName;
        $this->startTime = $startTime;
        $this->baseTicketPrice = $baseTicketPrice;
        $this->seatsAvailable = $seatsAvailable;
    }

    // Phương thức 1: Đặt ghế (Logic chung cho mọi rạp)
    public function bookSeat($quantity)
    {
        if ($quantity <= $this->seatsAvailable) {
            $this->seatsAvailable -= $quantity;
            return true;
        }
        return false;
    }

    // Phương thức 2: Getter lấy tên phim
    public function getMovieName()
    {
        return $this->movieName;
    }

    // Phương thức 3: Getter lấy giờ chiếu
    public function getStartTime()
    {
        return $this->startTime;
    }

    // --- ABSTRACT METHODS (POLYMORPHISM) ---
    // Bắt buộc lớp con phải định nghĩa cách tính tiền và hiển thị
    abstract public function calculateRevenue($ticketsSold);
    abstract public function showDetails();
}

// --- 2. LỚP CON 1: SUẤT CHIẾU THƯỜNG (INHERITANCE) ---
class StandardShowtime extends CinemaShowtime
{
    // 3 Thuộc tính riêng
    private $hasPopcornCombo;   // Có kèm bỏng nước không (Boolean)
    private $comboPrice;        // Giá bỏng nước
    private $isDiscountDay;     // Là ngày giảm giá?

    public function __construct($movieName, $startTime, $baseTicketPrice, $seatsAvailable, $hasPopcornCombo, $comboPrice, $isDiscountDay)
    {
        parent::__construct($movieName, $startTime, $baseTicketPrice, $seatsAvailable);
        $this->hasPopcornCombo = $hasPopcornCombo;
        $this->comboPrice = $comboPrice;
        $this->isDiscountDay = $isDiscountDay;
    }

    // Phương thức 1: Kiểm tra giảm giá
    public function getFinalTicketPrice()
    {
        // Nếu là ngày giảm giá, giảm 20%
        return $this->isDiscountDay ? ($this->baseTicketPrice * 0.8) : $this->baseTicketPrice;
    }

    // Phương thức 2 (Override): Tính doanh thu
    public function calculateRevenue($ticketsSold)
    {
        $ticketRevenue = $ticketsSold * $this->getFinalTicketPrice();
        $foodRevenue = $this->hasPopcornCombo ? ($ticketsSold * $this->comboPrice) : 0;
        return $ticketRevenue + $foodRevenue;
    }

    // Phương thức 3 (Override): Hiển thị thông tin
    public function showDetails()
    {
        $discountMsg = $this->isDiscountDay ? "<span style='color:red'>(Đã giảm 20%)</span>" : "";
        echo "<div class='ticket-card standard'>";
        echo "<h3>Vé Phổ Thông (Standard)</h3>";
        echo "<p>Phim: <strong>$this->movieName</strong></p>";
        echo "<p>Suất chiếu: $this->startTime</p>";
        echo "<p>Giá vé: " . number_format($this->getFinalTicketPrice()) . " đ $discountMsg</p>";
        echo "<p>Combo Bỏng/Nước: " . ($this->hasPopcornCombo ? "Có (" . number_format($this->comboPrice) . " đ)" : "Không") . "</p>";
        echo "</div>";
    }
}

// --- 3. LỚP CON 2: SUẤT CHIẾU VIP (INHERITANCE) ---
class VIPShowtime extends CinemaShowtime
{
    // 3 Thuộc tính riêng
    private $serviceFee;        // Phí phục vụ
    private $welcomeDrink;      // Đồ uống chào mừng
    private $hasMassageChair;   // Ghế massage

    public function __construct($movieName, $startTime, $baseTicketPrice, $seatsAvailable, $serviceFee, $welcomeDrink, $hasMassageChair)
    {
        parent::__construct($movieName, $startTime, $baseTicketPrice, $seatsAvailable);
        $this->serviceFee = $serviceFee;
        $this->welcomeDrink = $welcomeDrink;
        $this->hasMassageChair = $hasMassageChair;
    }

    // Phương thức 1: Lấy thông tin đồ uống
    public function serveDrink()
    {
        return "Đang phục vụ: " . $this->welcomeDrink;
    }

    // Phương thức 2 (Override): Tính doanh thu (Vé + Phí DV)
    public function calculateRevenue($ticketsSold)
    {
        return $ticketsSold * ($this->baseTicketPrice + $this->serviceFee);
    }

    // Phương thức 3 (Override): Hiển thị thông tin
    public function showDetails()
    {
        echo "<div class='ticket-card vip'>";
        echo "<h3>Vé Hạng Sang (VIP Gold)</h3>";
        echo "<p>Phim: <strong>$this->movieName</strong></p>";
        echo "<p>Suất chiếu: $this->startTime</p>";
        echo "<p>Giá vé gốc: " . number_format($this->baseTicketPrice) . " đ</p>";
        echo "<p>Phí phục vụ VIP: " . number_format($this->serviceFee) . " đ</p>";
        echo "<p>Tiện ích: " . $this->serveDrink() . "</p>";
        echo "<p>Ghế Massage: " . ($this->hasMassageChair ? "✅ Có sẵn" : "❌ Không") . "</p>";
        echo "</div>";
    }
}
