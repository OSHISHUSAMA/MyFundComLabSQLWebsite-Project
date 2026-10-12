#!/bin/bash
# ==============================================================================
# setup_permissions.sh : สคริปต์ตั้งค่าสิทธิ์ไฟล์สำหรับเว็บเซิร์ฟเวอร์ KMUTNB CS
# เครื่องเซิร์ฟเวอร์: project.cs.kmutnb.ac.th (CentOS Stream Linux 9 + Apache)
# บัญชีนักศึกษา: นายปฏิภาณ อินมูล / 6904062660068
# ==============================================================================

TARGET_DIR="${1:-$HOME/public_html}"

echo "=========================================================="
echo "  KMUTNB CS - Web Permission Setup Script"
echo "  เป้าหมายไดเรกทอรี: $TARGET_DIR"
echo "=========================================================="

if [ ! -d "$TARGET_DIR" ]; then
    echo "⚠️ ไม่พบไดเรกทอรี $TARGET_DIR กำลังสร้างโฟลเดอร์ขึ้นใหม่..."
    mkdir -p "$TARGET_DIR"
fi

# 1. ตั้งสิทธิ์โฟลเดอร์ public_html และโฟลเดอร์ย่อยทั้งหมด (เช่น images) ให้ Apache อ่านได้ (755)
chmod 755 "$TARGET_DIR"
find "$TARGET_DIR" -type d -exec chmod 755 {} +
echo "✓ ตั้งสิทธิ์โฟลเดอร์ทั้งหมด -> 755 (drwxr-xr-x) เรียบร้อย"

# 2. ตั้งสิทธิ์ไฟล์หน้าเว็บ (.html, .php, .css, .js, รูปภาพ) ให้ Apache อ่านได้ (644)
find "$TARGET_DIR" -type f -exec chmod 644 {} +
echo "✓ ตั้งสิทธิ์ไฟล์ทั้งหมด -> 644 (-rw-r--r--) เรียบร้อย"

# 3. คืนสิทธิ์ execute ให้กับสคริปต์นี้เพื่อให้รันซ้ำได้
chmod 755 "$TARGET_DIR/setup_permissions.sh" 2>/dev/null
chmod 755 "setup_permissions.sh" 2>/dev/null

# 4. ตรวจสอบการมีอยู่ของ db_config.php (สำหรับเชื่อมต่อ MariaDB)
if [ ! -f "$TARGET_DIR/db_config.php" ]; then
    echo "⚠️ คำเตือน: ไม่พบไฟล์ $TARGET_DIR/db_config.php"
    echo "   กรุณาอัปโหลด db_config.php ขึ้นมาด้วยเพื่อให้ระบบ Lab SQL เชื่อมต่อฐานข้อมูลได้"
else
    echo "✓ พบไฟล์ db_config.php สำหรับเชื่อมต่อฐานข้อมูลเรียบร้อย"
fi

echo "----------------------------------------------------------"
echo "✅ ปรับสิทธิ์ทุกไฟล์บนเซิร์ฟเวอร์เสร็จสมบูรณ์ 100%!"
echo "   ป้องกันปัญหา HTTP Error 403 Forbidden เรียบร้อยแล้ว"
echo ""
echo "   สามารถทดสอบเปิดหน้าเว็บไซต์ได้ที่:"
echo "   🔗 http://project.cs.kmutnb.ac.th/~6904062660068/"
echo "   🔗 http://project.cs.kmutnb.ac.th/~6904062660068/index.php"
echo "=========================================================="
