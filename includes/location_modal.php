<div id="locationModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('locationModal')">&times;</span>
        <h3 style="margin-bottom:15px; color:var(--naivas-orange);"><i class="fas fa-map-marker-alt"></i> Select Nearest Shop</h3>
        <div style="display:flex; flex-direction:column; gap:10px;">
            <?php
            $locStmt = $pdo->query("SELECT * FROM locations WHERE is_active = 1");
            while($loc = $locStmt->fetch()) {
                echo "<div onclick=\"selectLocation({$loc['id']}, '{$loc['name']}')\" style='padding:15px; border:1px solid #eee; border-radius:8px; cursor:pointer; display:flex; gap:15px; align-items:center;'>";
                echo "<i class='fas fa-store' style='color:#777; font-size:20px;'></i>";
                echo "<div><strong>{$loc['name']}</strong><br><small style='color:#777;'>{$loc['address']}</small></div>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
</div>
