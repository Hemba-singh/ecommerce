<div class="fk-section">
  	<div class="fk-section-header">
    	<h3 class="fk-section-title" style="font-size:16px;">Most Viewed Today</h3>
  	</div>
  	<div style="padding: 12px 18px;">
  		<ul id="trending">
  		<?php
  			$now = date('Y-m-d');
  			$conn = $pdo->open();

  			$stmt = $conn->prepare("SELECT * FROM products WHERE date_view=:now ORDER BY counter DESC LIMIT 10");
  			$stmt->execute(['now'=>$now]);
  			foreach($stmt as $row){
  				echo "<li><a href='product.php?product=".$row['slug']."'>".$row['name']."</a></li>";
  			}

  			$pdo->close();
  		?>
    	</ul>
  	</div>
</div>

<div class="fk-section">
  	<div class="fk-section-header">
    	<h3 class="fk-section-title" style="font-size:16px;">Join <?php echo htmlspecialchars($cms['site_name'] ?? 'akoimart'); ?> Newsletter</h3>
  	</div>
  	<div style="padding: 15px 18px;">
    	<p style="font-size:13px; color:var(--ako-muted); margin-bottom:12px;">Get updates on new arrivals and exclusive deals in your inbox.</p>
    	<form method="POST" action="subscribe.php">
	    	<div class="input-group">
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                <span class="input-group-btn">
                    <button type="submit" name="subscribe" class="btn fk-btn-primary"><i class="fa fa-envelope"></i></button>
                </span>
            </div>
	    </form>
  	</div>
</div>

<div class="fk-section">
  	<div class="fk-section-header">
    	<h3 class="fk-section-title" style="font-size:16px;">Follow Us</h3>
  	</div>
  	<div style="padding: 15px 18px; display:flex; gap:8px; flex-wrap:wrap;">
    	<a href="<?php echo htmlspecialchars($cms['facebook_url'] ?? '#'); ?>" target="_blank" class="btn btn-social-icon btn-facebook"><i class="fa fa-facebook"></i></a>
    	<a href="<?php echo htmlspecialchars($cms['twitter_url'] ?? '#'); ?>" target="_blank" class="btn btn-social-icon btn-twitter"><i class="fa fa-twitter"></i></a>
    	<a href="<?php echo htmlspecialchars($cms['instagram_url'] ?? '#'); ?>" target="_blank" class="btn btn-social-icon btn-instagram"><i class="fa fa-instagram"></i></a>
    	<a href="<?php echo htmlspecialchars($cms['linkedin_url'] ?? '#'); ?>" target="_blank" class="btn btn-social-icon btn-linkedin"><i class="fa fa-linkedin"></i></a>
  	</div>
</div>
