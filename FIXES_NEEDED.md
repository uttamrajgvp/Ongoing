# Missing Features & Fields - DigitalPro Admin Panel

## ✅ Already Implemented
- Products: Status, Downloads, Views columns
- Categories: All fields working
- Users: Basic listing

## ❌ Issues to Fix

### 1. **Coupons Admin Page - Schema Mismatch**
**Schema fields:**
- `discount_type` ENUM('flat', 'percentage') 
- `discount_value` DECIMAL(10,2)
- `min_purchase` DECIMAL(10,2)
- `max_discount` DECIMAL(10,2) - **MISSING in admin**
- `usage_limit` INT - **Named as `max_uses` in admin**
- `used_count` INT

**Current admin code uses:**
- `type` instead of `discount_type`
- `value` instead of `discount_value`
- `max_uses` instead of `usage_limit`

**Fix needed:** Align field names and add `max_discount` field

### 2. **Users Admin Page - Missing Features**
- ❌ Profile image display
- ❌ Block/Unblock user functionality  
- ❌ View user's purchase history link
- ❌ Last login tracking
- ❌ Updated_at timestamp

### 3. **Orders Admin Page - Missing Details**
- ❌ Order status (processing/completed/cancelled) - separate from payment_status
- ❌ Payment gateway column
- ❌ Transaction ID
- ❌ Discount amount in breakdown
- ❌ Tax amount in breakdown
- ❌ Subtotal display
- ❌ Coupon code used

### 4. **Support Tickets - Wrong Table Name**
**Schema table:** `support_tickets`
**Fields:** user_id, name, email, subject, message, status, priority

**Current Support class references wrong structure**
**Fix needed:** Update Support class to use correct table name

### 5. **Products Admin - Minor Missing**
- ❌ File size not displayed prominently
- ❌ Updated_at timestamp not shown

### 6. **Missing Admin Pages**
- ❌ **Testimonials Management** (complete table exists in schema)
  - Fields: user_id, name, email, rating, message, avatar, status (pending/approved/rejected)
  - Needed: Approve/reject testimonials, display on frontend

- ❌ **Activity Logs Viewer** (table exists)
  - Fields: user_id, action, entity_type, entity_id, ip_address, user_agent
  - Needed: View recent activity, filter by user/action

### 7. **Settings Page - Missing Fields**
Many settings from schema not in admin:
- ❌ Payment gateway settings (Stripe, Razorpay, PayPal keys)
- ❌ Email/SMTP settings
- ❌ GST/VAT percentage
- ❌ Default download limit
- ❌ Download expiry days
- ❌ Site logo upload

## 🎯 Priority Fixes

### HIGH PRIORITY:
1. Fix Coupons field names to match schema
2. Fix Support class table name
3. Add order breakdown details (order_status, payment_gateway, etc.)
4. Add payment gateway settings

### MEDIUM PRIORITY:
5. Add user block/unblock functionality
6. Create Testimonials admin page
7. Enhance settings page with all schema fields

### LOW PRIORITY:
8. Activity logs viewer
9. Profile image display in users list
10. File size prominent display

## 📝 Implementation Plan

1. **Fix Coupons** - Update field names, add max_discount
2. **Fix Support Class** - Change to support_tickets table
3. **Enhance Orders Page** - Add all missing order fields
4. **Enhance Users Page** - Add block/unblock, profile image
5. **Create Testimonials Page** - Full CRUD for testimonials
6. **Enhance Settings** - Add payment & email config sections
7. **Activity Logs** - Create viewer page

