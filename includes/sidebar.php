            <aside class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <div class="logo-icon">
                        <i class="fas fa-glass-whiskey"></i>
                    </div>
                    <div class="logo-text">
                        <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] == 'admin' || $_SESSION['user_role'] == 'super_admin')): ?>
                            <h2>Murang'a County Dairy</h2>
                            <span>Dairy Monitoring System</span>
                        <?php else: ?>
                            <h2><?php echo $_SESSION['dairy_name'] ?? 'MCDMS'; ?></h2>
                            <span>Dairy Milk Cooling System</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="sidebar-section-label">Main Menu</div>
                <nav class="sidebar-nav">
                    <?php if (isset($_SESSION['user_role']) && ($_SESSION['user_role'] == 'admin' || $_SESSION['user_role'] == 'super_admin')): ?>
                        <a href="../admin/dashboard.php" class="<?php echo $current_page == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-th-large"></i> Dashboard</a>
                        <a href="../admin/dairies.php" class="<?php echo $current_page == 'dairies' ? 'active' : ''; ?>"><i class="fas fa-building"></i> Dairies</a>
                        <a href="../admin/farmers.php" class="<?php echo $current_page == 'farmers' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Farmers</a>
                        <a href="../admin/milk_collected.php" class="<?php echo $current_page == 'milk_collected' ? 'active' : ''; ?>"><i class="fas fa-glass-whiskey"></i> Milk Collected</a>
                        <a href="../admin/payments.php" class="<?php echo $current_page == 'payments' ? 'active' : ''; ?>"><i class="fas fa-money-bill-wave"></i> Payments</a>
                        <a href="../admin/milk_sales.php" class="<?php echo $current_page == 'milk_sales' ? 'active' : ''; ?>"><i class="fas fa-truck"></i> Milk Sales</a>
                        
                        <div class="sidebar-section-label">System</div>
                        <a href="../admin/reports.php" class="<?php echo $current_page == 'reports' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Reports</a>
                        <a href="../admin/settings.php" class="<?php echo $current_page == 'settings' ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Settings</a>
                    <?php elseif (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'attendant'): ?>
                        <a href="../attendant/dashboard.php" class="<?php echo $current_page == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-th-large"></i> Dashboard</a>
                        <a href="../attendant/record_milk.php" class="<?php echo $current_page == 'record_milk' ? 'active' : ''; ?>"><i class="fas fa-plus-circle"></i> Record Milk</a>
                        <a href="../attendant/milk_records.php" class="<?php echo $current_page == 'milk_records' ? 'active' : ''; ?>"><i class="fas fa-list"></i> Milk Records</a>
                        <a href="../attendant/sell_milk.php" class="<?php echo $current_page == 'sell_milk' ? 'active' : ''; ?>"><i class="fas fa-truck"></i> Sell Milk</a>
                        <a href="../attendant/farmers.php" class="<?php echo $current_page == 'farmers' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Farmers</a>
                        <a href="../attendant/payments.php" class="<?php echo $current_page == 'payments' ? 'active' : ''; ?>"><i class="fas fa-money-bill-wave"></i> Payments</a>
                        
                        <div class="sidebar-section-label">System</div>
                        <a href="../attendant/reports.php" class="<?php echo $current_page == 'reports' ? 'active' : ''; ?>"><i class="fas fa-chart-line"></i> Reports</a>
                        <a href="../attendant/settings.php" class="<?php echo $current_page == 'settings' ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Settings</a>
                    <?php endif; ?>
                </nav>

                <div class="sidebar-footer">
                    <div class="sidebar-time">
                        <i class="far fa-clock"></i>
                        <span id="current-time"><?php echo date('d M Y, g:i A'); ?></span>
                    </div>
                </div>
            </aside>