<?php
/**
 *
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.View.Layouts
 * @since         CakePHP(tm) v 0.10.0.1076
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

$cakeDescription = __d('cake_dev', 'CakePHP: the rapid development php framework');
?>
<!DOCTYPE html>
<html>
<head>
	<?php echo $this->Html->charset(); ?>
	<title>
		<?php echo "AmeyoJ CRM" ?>
		<?php //echo $title_for_layout; ?>
	</title>

		<!-- CSS -->
		<?php echo $this->Html->css('bootstrap'); ?>
		<?php echo $this->Html->css('bootstrap.min'); ?>
		<?php echo $this->Html->css('style'); ?>
		<?php echo $this->Html->css('bootstrap-datepicker.css'); ?>
		<link rel="stylesheet" type="text/css" href="<?php echo $this->webroot; ?>css/south-street/jquery-ui-1.10.2.custom.min.css" />
		<?php echo $this->Html->css('jquery.timepicker.css'); ?>
		<?php echo $this->Html->css('jquery.datetimepicker.min'); ?>
		
		<!-- JS -->
		<?php echo $this->Html->script('jquery'); ?>
		<?php echo $this->Html->script('jquery-ui'); ?>
		<?php echo $this->Html->script('jquery.ui.datepicker-ja'); ?>
		<?php echo $this->Html->script('jquery.timepicker'); ?>
		<?php echo $this->Html->script('jquery.datetimepicker.full'); ?>
		<?php echo $this->Html->script('jquery.datetimepicker.full.min'); ?>
		<?php echo $this->Html->script('jquery.datetimepicker.min'); ?>

</head>
	<body>

		<div align="" class="container">

			<?php
				$home_active = null;
				$customers_active = null;
				$contacts_active = null;
				$callbacks_active = null;
				$mails_active = null;
				$settings_active = null;
				$users_active = null;
				
				if($this->name == 'Homes'){
					$home_active = "active";	
				}elseif($this->name == 'Customers'){
					$customers_active = "active";
				}elseif($this->name == 'Contacts'){
					$contacts_active = "active";
				}elseif($this->name == 'Callbacks'){
					$callbacks_active = "active";
				}elseif($this->name == 'Mails'){
					$mails_active = "active";
				}elseif($this->name == 'Settings'){
					$settings_active = "active";
				}elseif($this->name == 'Users'){
					$users_active = "active";
				}
			?>

			<?php //echo  $_SESSION['Auth']['User']['auth']; ?>

			<?php if( $this->name != 'User' && $this->request->action != 'login' ) { ?>
		  <!-- Navbar
		  ================================================== -->
		  <div class="bs-docs-section clearfix">
		    <div class="row">
		      <div class="col-lg-12">
		        <!--<div class="page-header">
		          <h1 id="navbar"><a href="https://www.tarui365.co.jp/" target="_blank"><img src="<?php echo $this->webroot; ?>img/logo.gif" /></a></h1>
		        </div>-->
		        <div class="bs-component">
		          <nav class="navbar navbar-inverse">
		            <div class="container-fluid">
		              <div class="navbar-header">
		                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-2">
		                  <span class="sr-only">Toggle navigation</span>
		                  <span class="icon-bar"></span>
		                  <span class="icon-bar"></span>
		                  <span class="icon-bar"></span>
		                </button>
		              </div>
									
		              <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-2">
		                <ul class="nav navbar-nav">
											<li class="<?php echo $home_active; ?>">
												<a href="<?php echo $this->webroot; ?>homes">Home
													<span class="sr-only">(current)</span>
													<?php if (!empty($warning)){?>
													<!--&nbsp;<span class="badge">-->
													<?php //echo $warning;?>
													<?php } ?>
													</span>
												</a>
											</li>
		                  <li class="<?php echo $customers_active; ?>"><a href="<?php echo $this->webroot; ?>customers">顧客検索<span class="sr-only">(current)</span></a></li>
		                  <li class="<?php echo $contacts_active; ?>"><a href="<?php echo $this->webroot; ?>contacts">対応履歴検索<span class="sr-only">(current)</span></a></li>		                  
		                  <?php if( $_SESSION['Auth']['User']['auth'] <> 0 ){ ?>
		                  <li class="<?php echo $settings_active; ?>"><a href="<?php echo $this->webroot; ?>settings">設定</a></li>
		                  <?php } ?>

											<?php if( $_SESSION['Auth']['User']['auth'] == 99 ){ ?>
											<li class="<?php echo $users_active; ?>"><a href="<?php echo $this->webroot; ?>users">ユーザ管理</a></li>
		                  <?php } ?>
						  <li class="<?php echo $callbacks_active; ?>"><a href="<?php echo $this->webroot; ?>callbacks">コールバック予約<span class="sr-only">(current)</span></a></li>
		                  <li><a href="<?php echo $this->webroot; ?>users/logout">ログアウト</a></li>

		                </ul>
		                <ul class="nav navbar-nav navbar-right">
		                  <li><a href="#" TARGET="_blank"><?php echo $_SESSION['Auth']['User']['user_name']; ?></a></li>
		                </ul>
		              </div>
		            </div>
		          </nav>
		        </div><!-- /example -->

		      </div>
		    </div>
		  </div>
			<?php } ?>

			<?php echo $this->Session->flash(); ?>

			<?php echo $this->fetch('content'); ?>

			<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
			<!--
			<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
			-->
			<!-- Include all compiled plugins (below), or include individual files as needed -->
		</div>
	<?php echo $this->element('sql_dump'); ?>
	</body>
</html>
