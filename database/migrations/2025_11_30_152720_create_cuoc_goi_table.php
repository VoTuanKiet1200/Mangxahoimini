<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCuocGoiTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cuoc_goi', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('call_id')->unique();

            $table->unsignedBigInteger('nguoi_goi_id');
            $table->unsignedBigInteger('nguoi_nhan_id');

            $table->enum('loai', ['audio', 'video'])->default('audio');

            // ✅ trạng thái chỉ còn 2 giá trị
            $table->enum('trang_thai', ['dang_goi', 'ket_thuc'])->default('dang_goi');

            // ✅ thêm lý do kết thúc (theo cách bạn chọn)
            $table->enum('ly_do_ket_thuc', ['binh_thuong', 'tu_choi', 'khong_nghe', 'loi'])
                ->nullable()
                ->after('trang_thai');

            $table->timestamp('thoi_gian_bat_dau')->nullable()->useCurrent();
            $table->timestamp('thoi_gian_ket_thuc')->nullable();

            $table->integer('thoi_luong')->default(0);
            $table->timestamps();

            $table->foreign('nguoi_goi_id')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->foreign('nguoi_nhan_id')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->index(['nguoi_goi_id', 'nguoi_nhan_id']);
            $table->index('call_id');
            $table->index('trang_thai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuoc_goi');
    }
}
