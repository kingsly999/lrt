<!DOCTYPE html
	PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>Edit Client - Pixel Promedia Solutions</title>
	<script src="js/jquery-1.11.3.min.js"></script>
	<link href="style.css" rel="stylesheet" />
</head>

<body>
	<?
	session_start();
	if ($_SESSION['id'] == '') {
		header('Location:index.php');
	} else {
		if ($_SESSION['Status'] == '2') {
			include('project_header.php');
		} elseif ($_SESSION['Status'] == '3') {
			include('main_head.php');
		} elseif ($_SESSION['Status'] == '1') {
			include('employ_header.php');
		}
		?>
		<div id="Whole">

			<?
			extract($_REQUEST);
			require_once "database.php";
			$sql22 = "select * from view_client where id='" . $_REQUEST['id'] . "'";
			$result = mysql_query($sql22);
			$output = mysql_fetch_array($result);
			if ($_REQUEST['sub'] != "") {
				if ($_REQUEST['cat'] == 'With') {

					$imp = implode(',', $ss);
					echo $sql = "update view_client set name='$client',des='$row1',c_name='$contact',c_mail='$mail',c_phone='$phone',country='$cntry',withwithout='$cat',viewa='$view1',
viewb='$view2',viewc='$view3',viewd='$view4',viewe='$view5',viewf='$view6',viewg='$view7',viewh='$view8',viewi='$view9',viewj='$view10',inputassign='$pen',
project_type='$imp',outa='$out1',outb='$out2',cateogery='$cate',folder='$folder',subfolder='$subfolder',otherfillter='$other' where id='" . $_REQUEST['id'] . "'";
					$edit = mysql_query($sql) or die(mysql_error());
					header("location:edit-client-view.php?add=success");

				} elseif ($_REQUEST['cat'] == 'Without') {

					$imp = implode(',', $ss);
					$sql = "update view_client set name='$client',des='$row1',c_name='$contact',c_mail='$mail',c_phone='$phone',country='$cntry',withwithout='$cat',viewa='',
viewb='',viewc='',viewd='',viewe='',viewf='',viewg='',viewh='',viewi='',viewj='',inputassign='$pen',
project_type='$imp',outa='$out1',outb='$out2',cateogery='$cate',folder='$folder',subfolder='$subfolder',otherfillter='$other' where id='" . $_REQUEST['id'] . "'";
					$edit = mysql_query($sql) or die(mysql_error());
					header("location:edit-client-view.php?add=success");
				}
			}
			if ($_REQUEST['add'] == 'success') {
				$msg = "Update Successfully";
				echo "<head><META HTTP-EQUIV=Refresh CONTENT='2;edit-client-view.php'></head>";
			}
			?>
			<div class="section">
				<form action="edit-client-view.php" method="post">
					<h3>
						<? echo $msg; ?>
					</h3>
					<input type="hidden" name="id" value="<? echo $_REQUEST['id']; ?>" />

					<div class="check">
						<div class="emp-con22">Client Name</div>
						<div class="emp-con33"><input type="text" name="client" value="<? echo $output['name']; ?>"
								size="30px" /></div>

						<div class="emp-con22">Project Type</div>
						<div class="emp-con33">
							<select style="width:303px" name="ss[]" multiple="multiple" size="0px">
								<? $empnm = explode(',', $output['project_type']);
								foreach ($empnm as $empid) {
									?>
									<option value="Real Estate Photo Editing" <?php if ($empid == 'Real Estate Photo Editing') {
										echo 'selected="selected"';
									} ?>>Real Estate Photo Editing</option>
									<option value="Image Clipping" <?php if ($empid == 'Image Clipping') {
										echo 'selected="selected"';
									} ?>>Image Clipping</option>
									<option value="Photo Enhancement" <?PHP if ($empid == 'Photo Enhancement') {
										echo 'selected="selected"';
									} ?>>Photo Enhancement</option>
									<option value="Photo Retouching" <?php if ($empid == 'Photo Retouching') {
										echo 'selected="selected"';
									} ?>>Photo Retouching</option>
									<option value="Photo Manipulation" <?php if ($empid == 'Photo Manipulation') {
										echo 'selected="selected"';
									} ?>>Photo Manipulation</option>
								<? } ?>
							</select>
						</div>
					</div>

					<table align="left">
						<tr>
							<td>
								<script>

									$(document).ready(function () {
										if ($("#r1").is(":checked")) {
	<? if ($output['withwithout'] == 'With') { ?>
													$("#parent2").hide();
													$("#parent1").show(); 
	 	<? } else { ?>
													$("#parent1").hide();
													$("#parent2").show(); 
	  	<? } ?>

	}
									});
									$(document).ready(function () {
										$(".above").click(function () {
											if ($('input[name=cat]:checked').val() == "Without") {
												$("#parent2").show("fast");
												$("#parent1").hide();
											} else {
												$("#parent1").show("fast");
												$("#parent2").hide();
											}
										});
									});

								</script>
								<div class="oll">Category</div>
								<div class="space">

									<input type="radio" name="cat" value="With" <? if ($output['withwithout'] == 'With') { ?>
										checked="checked"
									<? } ?> required class="above"
									onclick= "process(this.value)"
									<? if ($output['withwithout'] == 'With') { ?> id="r1"
									<? } ?> /> With Category
								</div>
								<div class="space2">
									<input type="radio" name="cat" value="Without" <? if ($output['withwithout'] == 'Without') { ?> checked="checked"
									<? } ?> class="above" required
									onclick= "process(this.value)"
									<? if ($output['withwithout'] == 'Without') { ?> id="r1"
									<? } ?> />Without Catergory
								</div>

								<table id="parent2" class="ttable-mar22">
									<tr>
										<?
										if ($output['withwithout'] == 'Without') {
											?>
											<td>

												<ol style="list-style:none">
													<li class=""><input type="text" name="out1"
															value="<? echo $output['outa']; ?>" size="25px" class="input_box" />
													</li>
												</ol>
											</td>
											<td>
												<ol style="list-style:none">
													<li class=""><input type="text" name="out2"
															value="<? echo $output['outb']; ?>" size="5px" maxlength="3"
															class="min_box" />Mins</li>
												</ol>
											</td>
										<? } ?>
									</tr>
								</table>
								<? //}
									//else{
									?>
								<table id="parent1">
									<?
									if ($output['withwithout'] == 'With') {
										$wview = array($output['viewa'], $output['viewb'], $output['viewc'], $output['viewd'], $output['viewe']);
										$mview = array($output['viewf'], $output['viewg'], $output['viewh'], $output['viewi'], $output['viewj']);
										?>
										<tr>
											<td>

												<ol style="list-style:none">
													<?
													$i = 1;
													foreach ($wview as $wv) {
														if ($wv != "") {
															?>
															<li class="list_pad"> <input type="text" name="view$i"
																	value="<? echo $wv; ?>" size="30px" class="input_box" /></li>
															<? $i++;
														}
													} ?>
												</ol>
											</td>
											<td>
												<ol style="list-style:none; width:100%;">
													<?
													$j = 6;
													foreach ($mview as $mv) {
														if ($mv != "") {
															?>
															<li class="list_pad"> <input type="text" name="viewj"
																	value="<? echo $mv; ?>" size="3px" maxlength="3"
																	class="min_box" />Mins</li>
															<? $j++;
														}
													} ?>

												</ol>
											</td>
										</tr>
									<? } ?>
								</table>
								<? //} ?>
							</td>
						</tr>
						<tr>
							<td>
								<div class="oll">Project Reporting Criteria</div>

								<div class="space"><input type="radio" name="pen" value="Pre-Assign" <? if ($output['inputassign'] == 'Pre-Assign') {
									echo 'checked="checked"';
								} ?> required />
									Pre-Assign </div>
								<div class="space2"><input type="radio" name="pen" value="Direct Input" <? if ($output['inputassign'] == 'Direct Input') {
									echo 'checked="checked"';
								} ?> required
									/>Direct Input </div>
							</td>
						</tr>
						<tr>
							<td>
								<div class="oll">Instruction</div>
								<div class="space2"><textarea rows="2" name="row1"
										cols="90"><? echo $output['des']; ?></textarea></div>
							</td>
						</tr>
						<tr>
							<td>
								<div class="oll">Contact Name</div>
								<div class="space55"><input type="text" name="contact" size="40px"
										value="<? echo $output['c_name']; ?>" class="input_box" /></div>
								<div class="oll">Contact Mail ID</div>
								<div class="space55"><input type="text" name="mail" size="45px"
										value="<? echo $output['c_mail']; ?>" class="input_box" /></div>
							</td>
						</tr>
						<tr>
							<td>
								<div class="oll">Contact Ph#</div>
								<div class="space55"><input type="text" name="phone" size="40px"
										value="<? echo $output['c_phone']; ?>" class="input_box" /></div>

								<div class="oll">Country</div>
								<div class="space55">
									<select style="color:#a9a9a9;height:28px;" name="cntry" class="select_country" required
										id="Country" />
									<option selected="selected">Select Country</option>
									<option value="United States" <?php if ($output['country'] == 'United States') {
										echo 'selected="selected"';
									} ?>>United States</option>
									<option value="United Kingdom" <?php if ($output['country'] == 'United Kingdom') {
										echo 'selected="selected"';
									} ?>>United Kingdom</option>
									<option value="Afghanistan" <?php if ($output['country'] == 'Afghanistan') {
										echo 'selected="selected"';
									} ?>>Afghanistan</option>
									<option value="Albania" <?php if ($output['country'] == 'Albania') {
										echo 'selected="selected"';
									} ?> >Albania</option>
									<option value="Algeria" <?php if ($output['country'] == 'Algeria') {
										echo 'selected="selected"';
									} ?>>Algeria</option>
									<option value="American Samoa" <?php if ($output['country'] == 'American Samoa') {
										echo 'selected="selected"';
									} ?>>American Samoa</option>
									<option value="Andorra" <?php if ($output['country'] == 'Andorra') {
										echo 'selected="selected"';
									} ?>>Andorra</option>
									<option value="Angola" <?php if ($output['country'] == 'Angola') {
										echo 'selected="selected"';
									} ?>>Angola</option>
									<option value="Anguilla" <?php if ($output['country'] == 'Anguilla') {
										echo 'selected="selected"';
									} ?>>Anguilla</option>
									<option value="Antarctica" <?php if ($output['country'] == 'Antarctica') {
										echo 'selected="selected"';
									} ?>>Antarctica</option>
									<option value="Antigua and Barbuda" <?php if ($output['country'] == 'Antigua and Barbuda') {
										echo 'selected="selected"';
									} ?>>Antigua and Barbuda</option>
									<option value="Argentina" <?php if ($output['country'] == 'Argentina') {
										echo 'selected="selected"';
									} ?>>Argentina</option>
									<option value="Armenia" <?php if ($output['country'] == 'Armenia') {
										echo 'selected="selected"';
									} ?>>Armenia</option>
									<option value="Aruba" <?php if ($output['country'] == 'Aruba') {
										echo 'selected="selected"';
									} ?>>Aruba</option>
									<option value="Australia" <?php if ($output['country'] == 'Australia') {
										echo 'selected="selected"';
									} ?>>Australia</option>
									<option value="Austria" <?php if ($output['country'] == 'Austria') {
										echo 'selected="selected"';
									} ?>>Austria</option>
									<option value="Azerbaijan" <?php if ($output['country'] == 'Azerbaijan') {
										echo 'selected="selected"';
									} ?>>Azerbaijan</option>
									<option value="Bahamas" <?php if ($output['country'] == 'Bahamas') {
										echo 'selected="selected"';
									} ?>>Bahamas</option>
									<option value="Bahrain" <?php if ($output['country'] == 'Bahrain') {
										echo 'selected="selected"';
									} ?>>Bahrain</option>
									<option value="Bangladesh" <?php if ($output['country'] == 'Bangladesh') {
										echo 'selected="selected"';
									} ?>>Bangladesh</option>
									<option value="Barbados" <?php if ($output['country'] == 'Barbados') {
										echo 'selected="selected"';
									} ?>>Barbados</option>
									<option value="Belarus" <?php if ($output['country'] == 'Belarus') {
										echo 'selected="selected"';
									} ?>>Belarus</option>
									<option value="Belgium" <?php if ($output['country'] == 'Belgium') {
										echo 'selected="selected"';
									} ?>>Belgium</option>
									<option value="Belize" <?php if ($output['country'] == 'Belize') {
										echo 'selected="selected"';
									} ?>>Belize</option>
									<option value="Benin" <?php if ($output['country'] == 'Benin') {
										echo 'selected="selected"';
									} ?>>Benin</option>
									<option value="Bermuda" <?php if ($output['country'] == 'Bermuda') {
										echo 'selected="selected"';
									} ?>>Bermuda</option>
									<option value="Bhutan" <?php if ($output['country'] == 'Bhutan') {
										echo 'selected="selected"';
									} ?>>Bhutan</option>
									<option value="Bolivia" <?php if ($output['country'] == 'Bolivia') {
										echo 'selected="selected"';
									} ?>>Bolivia</option>
									<option value="Bosnia and Herzegovina" <?php if ($output['country'] == 'Bosnia and Herzegovina') {
										echo 'selected="selected"';
									} ?>
										>Bosnia and Herzegovina</option>
									<option value="Botswana" <?php if ($output['country'] == 'Botswana') {
										echo 'selected="selected"';
									} ?>>Botswana</option>
									<option value="Bouvet Island" <?php if ($output['country'] == 'Bouvet Island') {
										echo 'selected="selected"';
									} ?>>Bouvet Island</option>
									<option value="Brazil" <?php if ($output['country'] == 'Brazil') {
										echo 'selected="selected"';
									} ?>>Brazil</option>
									<option value="British Indian Ocean Territory" <?php if ($output['country'] == 'British Indian Ocean Territory') {
										echo 'selected="selected"';
									} ?>>British Indian Ocean Territory</option>
									<option value="Brunei Darussalam" <?php if ($output['country'] == 'Brunei Darussalam') {
										echo 'selected="selected"';
									} ?>>Brunei Darussalam</option>
									<option value="Bulgaria" <?php if ($output['country'] == 'Bulgaria') {
										echo 'selected="selected"';
									} ?>>Bulgaria</option>
									<option value="Burkina Faso" <?php if ($output['country'] == 'Burkina Faso') {
										echo 'selected="selected"';
									} ?>>Burkina Faso</option>
									<option value="Burundi" <?php if ($output['country'] == 'Burundi') {
										echo 'selected="selected"';
									} ?>>Burundi</option>
									<option value="Cambodia" <?php if ($output['country'] == 'Cambodia') {
										echo 'selected="selected"';
									} ?>>Cambodia</option>
									<option value="Cameroon" <?php if ($output['country'] == 'Cameroon') {
										echo 'selected="selected"';
									} ?>>Cameroon</option>
									<option value="Canada" <?php if ($output['country'] == 'Canada') {
										echo 'selected="selected"';
									} ?>>Canada</option>
									<option value="Cape Verde" <?php if ($output['country'] == 'Cape Verde') {
										echo 'selected="selected"';
									} ?>>Cape Verde</option>
									<option value="Cayman Islands" <?php if ($output['country'] == 'United States') {
										echo 'selected="selected"';
									} ?>>Cayman Islands</option>
									<option value="Central African Republic" <?php if ($output['country'] == 'Central African Republic') {
										echo 'selected="selected"';
									} ?>
										>Central African Republic</option>
									<option value="Chad" <?php if ($output['country'] == 'Chad') {
										echo 'selected="selected"';
									} ?> >Chad</option>
									<option value="Chile" <?php if ($output['country'] == 'Chile') {
										echo 'selected="selected"';
									} ?>>Chile</option>
									<option value="China" <?php if ($output['country'] == 'China') {
										echo 'selected="selected"';
									} ?>>China</option>
									<option value="Christmas Island" <?php if ($output['country'] == 'Christmas Island') {
										echo 'selected="selected"';
									} ?>>Christmas Island</option>
									<option value="Cocos (Keeling) Islands" <?php if ($output['country'] == 'Cocos (Keeling) Islands') {
										echo 'selected="selected"';
									} ?>
										>Cocos (Keeling) Islands</option>
									<option value="Colombia" <?php if ($output['country'] == 'Colombia') {
										echo 'selected="selected"';
									} ?>>Colombia</option>
									<option value="Comoros" <?php if ($output['country'] == 'Comoros') {
										echo 'selected="selected"';
									} ?>>Comoros</option>
									<option value="Congo" <?php if ($output['country'] == 'Congo') {
										echo 'selected="selected"';
									} ?>>Congo</option>
									<option value="Congo, The Democratic Republic of The" <?php if ($output['country'] == 'Congo, The Democratic Republic of The') {
										echo 'selected="selected"';
									} ?>>Congo, The Democratic Republic of The</option>
									<option value="Cook Islands" <?php if ($output['country'] == 'Cook Islands') {
										echo 'selected="selected"';
									} ?>>Cook Islands</option>
									<option value="Costa Rica" <?php if ($output['country'] == 'Costa Rica') {
										echo 'selected="selected"';
									} ?>>Costa Rica</option>
									<option value="Cote D'ivoire" <?php if ($output['country'] == 'Cote D ivoire') {
										echo 'selected="selected"';
									} ?>>Cote D'ivoire </option>
									<option value="Croatia" <?php if ($output['country'] == 'Croatia') {
										echo 'selected="selected"';
									} ?>>Croatia</option>
									<option value="Cuba" <?php if ($output['country'] == 'Cuba') {
										echo 'selected="selected"';
									} ?>>Cuba</option>
									<option value="Cyprus" <?php if ($output['country'] == 'Cyprus') {
										echo 'selected="selected"';
									} ?>>Cyprus</option>
									<option value="Czech Republic" <?php if ($output['country'] == 'Czech Republic') {
										echo 'selected="selected"';
									} ?>>Czech Republic</option>
									<option value="Denmark" <?php if ($output['country'] == 'Denmark') {
										echo 'selected="selected"';
									} ?>>Denmark</option>
									<option value="Djibouti" <?php if ($output['country'] == 'Djibouti') {
										echo 'selected="selected"';
									} ?>>Djibouti</option>
									<option value="Dominica" <?php if ($output['country'] == 'Dominica') {
										echo 'selected="selected"';
									} ?>>Dominica</option>
									<option value="Dominican Republic" <?php if ($output['country'] == 'Dominican Republic') {
										echo 'selected="selected"';
									} ?>>Dominican Republic</option>
									<option value="Ecuador" <?php if ($output['country'] == 'Ecuador') {
										echo 'selected="selected"';
									} ?>>Ecuador</option>
									<option value="Egypt" <?php if ($output['country'] == 'Egypt') {
										echo 'selected="selected"';
									} ?>>Egypt</option>
									<option value="El Salvador" <?php if ($output['country'] == 'El Salvador') {
										echo 'selected="selected"';
									} ?>>El Salvador</option>
									<option value="Equatorial Guinea" <?php if ($output['country'] == 'Equatorial Guinea') {
										echo 'selected="selected"';
									} ?>>Equatorial Guinea</option>
									<option value="Eritrea" <?php if ($output['country'] == 'Eritrea') {
										echo 'selected="selected"';
									} ?>>Eritrea</option>
									<option value="Estonia" <?php if ($output['country'] == 'Estonia') {
										echo 'selected="selected"';
									} ?>>Estonia</option>
									<option value="Ethiopia" <?php if ($output['country'] == 'Ethiopia') {
										echo 'selected="selected"';
									} ?>>Ethiopia</option>
									<option value="Falkland Islands (Malvinas)" <?php if ($output['country'] == 'Falkland Islands (Malvinas)') {
										echo 'selected="selected"';
									} ?>>Falkland Islands (Malvinas)</option>
									<option value="Faroe Islands" <?php if ($output['country'] == 'Faroe Islands') {
										echo 'selected="selected"';
									} ?>>Faroe Islands</option>
									<option value="Fiji" <?php if ($output['country'] == 'Fiji') {
										echo 'selected="selected"';
									} ?>>Fiji</option>
									<option value="Finland" <?php if ($output['country'] == 'Finland') {
										echo 'selected="selected"';
									} ?>>Finland</option>
									<option value="France" <?php if ($output['country'] == 'France') {
										echo 'selected="selected"';
									} ?>>France</option>
									<option value="French Guiana" <?php if ($output['country'] == 'French Guiana') {
										echo 'selected="selected"';
									} ?>>French Guiana</option>
									<option value="French Polynesia" <?php if ($output['country'] == 'French Polynesia') {
										echo 'selected="selected"';
									} ?>>French Polynesia</option>
									<option value="French Southern Territories" <?php if ($output['country'] == 'French Southern Territories') {
										echo 'selected="selected"';
									} ?>>French Southern Territories</option>
									<option value="Gabon" <?php if ($output['country'] == 'Gabon') {
										echo 'selected="selected"';
									} ?>>Gabon</option>
									<option value="Gambia" <?php if ($output['country'] == 'Gambia') {
										echo 'selected="selected"';
									} ?>>Gambia</option>
									<option value="Georgia" <?php if ($output['country'] == 'Georgia') {
										echo 'selected="selected"';
									} ?>>Georgia</option>
									<option value="Germany" <?php if ($output['country'] == 'Germany') {
										echo 'selected="selected"';
									} ?>>Germany</option>
									<option value="Ghana" <?php if ($output['country'] == 'Ghana') {
										echo 'selected="selected"';
									} ?>>Ghana</option>
									<option value="Gibraltar" <?php if ($output['country'] == 'Gibraltar') {
										echo 'selected="selected"';
									} ?>>Gibraltar</option>
									<option value="Greece" <?php if ($output['country'] == 'Greece') {
										echo 'selected="selected"';
									} ?>>Greece</option>
									<option value="Greenland" <?php if ($output['country'] == 'Greenland') {
										echo 'selected="selected"';
									} ?>>Greenland</option>
									<option value="Grenada" <?php if ($output['country'] == 'Grenada') {
										echo 'selected="selected"';
									} ?>>Grenada</option>
									<option value="Guadeloupe" <?php if ($output['country'] == 'Guadeloupe') {
										echo 'selected="selected"';
									} ?>>Guadeloupe</option>
									<option value="Guam" <?php if ($output['country'] == 'Guam') {
										echo 'selected="selected"';
									} ?>>Guam</option>
									<option value="Guatemala" <?php if ($output['country'] == 'Guatemala') {
										echo 'selected="selected"';
									} ?>>Guatemala</option>
									<option value="Guinea" <?php if ($output['country'] == 'Guinea') {
										echo 'selected="selected"';
									} ?>>Guinea</option>
									<option value="Guinea-bissau" <?php if ($output['country'] == 'Guinea-bissau') {
										echo 'selected="selected"';
									} ?>>Guinea-bissau</option>
									<option value="Guyana" <?php if ($output['country'] == 'Guyana') {
										echo 'selected="selected"';
									} ?>>Guyana</option>
									<option value="Haiti" <?php if ($output['country'] == 'Haiti') {
										echo 'selected="selected"';
									} ?>>Haiti</option>
									<option value="Heard Island and Mcdonald Islands" <?php if ($output['country'] == 'Heard Island and Mcdonald Islands') {
										echo 'selected="selected"';
									} ?>>Heard Island and Mcdonald Islands</option>
									<option value="Holy See (Vatican City State)" <?php if ($output['country'] == 'Holy See (Vatican City State)') {
										echo 'selected="selected"';
									} ?>>Holy See (Vatican City State)</option>
									<option value="Honduras" <?php if ($output['country'] == 'Honduras') {
										echo 'selected="selected"';
									} ?>>Honduras</option>
									<option value="Hong Kong" <?php if ($output['country'] == 'Hong Kong') {
										echo 'selected="selected"';
									} ?>>Hong Kong</option>
									<option value="Hungary" <?php if ($output['country'] == 'Hungary') {
										echo 'selected="selected"';
									} ?>>Hungary</option>
									<option value="Iceland" <?php if ($output['country'] == 'Iceland') {
										echo 'selected="selected"';
									} ?>>Iceland</option>
									<option value="India" <?php if ($output['country'] == 'India') {
										echo 'selected="selected"';
									} ?>>India</option>
									<option value="Indonesia" <?php if ($output['country'] == 'Indonesia') {
										echo 'selected="selected"';
									} ?>>Indonesia</option>
									<option value="Iran, Islamic Republic of" <?php if ($output['country'] == 'Iran, Islamic Republic of') {
										echo 'selected="selected"';
									} ?>>Iran, Islamic Republic of</option>
									<option value="Iraq" <?php if ($output['country'] == 'Iraq') {
										echo 'selected="selected"';
									} ?>>Iraq</option>
									<option value="Ireland" <?php if ($output['country'] == 'Ireland') {
										echo 'selected="selected"';
									} ?>>Ireland</option>
									<option value="Israel" <?php if ($output['country'] == 'Israel') {
										echo 'selected="selected"';
									} ?>>Israel</option>
									<option value="Italy" <?php if ($output['country'] == 'Italy') {
										echo 'selected="selected"';
									} ?>>Italy</option>
									<option value="Jamaica" <?php if ($output['country'] == 'Jamaica') {
										echo 'selected="selected"';
									} ?>>Jamaica</option>
									<option value="Japan" <?php if ($output['country'] == 'Japan') {
										echo 'selected="selected"';
									} ?>>Japan</option>
									<option value="Jordan" <?php if ($output['country'] == 'Jordan') {
										echo 'selected="selected"';
									} ?>>Jordan</option>
									<option value="Kazakhstan" <?php if ($output['country'] == 'Kazakhstan') {
										echo 'selected="selected"';
									} ?>>Kazakhstan</option>
									<option value="Kenya" <?php if ($output['country'] == 'Kenya') {
										echo 'selected="selected"';
									} ?>>Kenya</option>
									<option value="Kiribati" <?php if ($output['country'] == 'Kiribati') {
										echo 'selected="selected"';
									} ?>>Kiribati</option>
									<option value="Korea, Democratic People's Republic of" <?php if ($output['country'] == 'Korea, Democratic Peoples Republic of') {
										echo 'selected="selected"';
									} ?>>Korea, Democratic People's Republic of</option>
									<option value="Korea, Republic of" <?php if ($output['country'] == 'Korea, Republic of') {
										echo 'selected="selected"';
									} ?>>Korea, Republic of</option>
									<option value="Kuwait" <?php if ($output['country'] == 'Kuwait') {
										echo 'selected="selected"';
									} ?>>Kuwait</option>
									<option value="Kyrgyzstan" <?php if ($output['country'] == 'Kyrgyzstan') {
										echo 'selected="selected"';
									} ?>>Kyrgyzstan</option>
									<option value="Lao People's Democratic Republic" <?php if ($output['country'] == 'Lao Peoples Democratic Republic') {
										echo 'selected="selected"';
									} ?>>Lao People's Democratic Republic</option>
									<option value="Latvia" <?php if ($output['country'] == 'Latvia') {
										echo 'selected="selected "';
									} ?>>Latvia</option> 
	<option value="Lebanon"<?php if ($output['country'] == 'Lebanon') {
		echo 'selected="selected"';
	} ?>>Lebanon</option>
									<option value="Lesotho" <?php if ($output['country'] == 'Lesotho') {
										echo 'selected="selected"';
									} ?>>Lesotho</option>
									<option value="Liberia" <?php if ($output['country'] == 'Liberia') {
										echo 'selected="selected"';
									} ?>>Liberia</option>
									<option value="Libyan Arab Jamahiriya" <?php if ($output['country'] == 'Libyan Arab Jamahiriya') {
										echo 'selected="selected"';
									} ?>
										>Libyan Arab Jamahiriya</option>
									<option value="Liechtenstein" <?php if ($output['country'] == 'Liechtenstein') {
										echo 'selected="selected"';
									} ?>>Liechtenstein</option>
									<option value="Lithuania" <?php if ($output['country'] == 'Lithuania') {
										echo 'selected="selected"';
									} ?>>Lithuania</option>
									<option value="Luxembourg" <?php if ($output['country'] == 'Luxembourg') {
										echo 'selected="selected"';
									} ?>>Luxembourg</option>
									<option value="Macao" <?php if ($output['country'] == 'Macao') {
										echo 'selected="selected"';
									} ?>>Macao</option>
									<option value="Macedonia, The Former Yugoslav Republic of" <?php if ($output['country'] == 'Macedonia, The Former Yugoslav Republic of') {
										echo 'selected="selected"';
									} ?>>Macedonia, The Former Yugoslav Republic of
									</option>
									<option value="Madagascar" <?php if ($output['country'] == 'Madagascar') {
										echo 'selected="selected"';
									} ?>>Madagascar</option>
									<option value="Malawi" <?php if ($output['country'] == 'Malawi') {
										echo 'selected="selected"';
									} ?>>Malawi</option>
									<option value="Malaysia" <?php if ($output['country'] == 'Malaysia') {
										echo 'selected="selected"';
									} ?>>Malaysia</option>
									<option value="Maldives" <?php if ($output['country'] == 'Maldives') {
										echo 'selected="selected"';
									} ?>>Maldives</option>
									<option value="Mali" <?php if ($output['country'] == 'Mali') {
										echo 'selected="selected"';
									} ?>>Mali</option>
									<option value="Malta" <?php if ($output['country'] == 'Malta') {
										echo 'selected="selected"';
									} ?>>Malta</option>
									<option value="Marshall Islands" <?php if ($output['country'] == 'Marshall Islands') {
										echo 'selected="selected"';
									} ?>>Marshall Islands</option>
									<option value="Martinique" <?php if ($output['country'] == 'Martinique') {
										echo 'selected="selected"';
									} ?>>Martinique</option>
									<option value="Mauritania" <?php if ($output['country'] == 'Mauritania') {
										echo 'selected="selected"';
									} ?>>Mauritania</option>
									<option value="Mauritius" <?php if ($output['country'] == 'Mauritius') {
										echo 'selected="selected"';
									} ?>>Mauritius</option>
									<option value="Mayotte" <?php if ($output['country'] == 'Mayotte') {
										echo 'selected="selected"';
									} ?>>Mayotte</option>
									<option value="Mexico" <?php if ($output['country'] == 'Mexico') {
										echo 'selected="selected"';
									} ?>>Mexico</option>
									<option value="Micronesia, Federated States of" <?php if ($output['country'] == 'Micronesia, Federated States of') {
										echo 'selected="selected"';
									} ?>>Micronesia, Federated States of</option>
									<option value="Moldova, Republic of" <?php if ($output['country'] == 'Moldova, Republic of') {
										echo 'selected="selected"';
									} ?>>Moldova, Republic of</option>
									<option value="Monaco" <?php if ($output['country'] == 'Monaco') {
										echo 'selected="selected"';
									} ?>>Monaco</option>
									<option value="Mongolia" <?php if ($output['country'] == 'Mongolia') {
										echo 'selected="selected"';
									} ?>>Mongolia</option>
									<option value="Montserrat" <?php if ($output['country'] == 'Montserrat') {
										echo 'selected="selected"';
									} ?>>Montserrat</option>
									<option value="Morocco" <?php if ($output['country'] == 'Morocco') {
										echo 'selected="selected"';
									} ?>>Morocco</option>
									<option value="Mozambique" <?php if ($output['country'] == 'Mozambique') {
										echo 'selected="selected"';
									} ?>>Mozambique</option>
									<option value="Myanmar" <?php if ($output['country'] == 'Myanmar') {
										echo 'selected="selected"';
									} ?>>Myanmar</option>
									<option value="Namibia" <?php if ($output['country'] == 'Namibia') {
										echo 'selected="selected"';
									} ?>>Namibia</option>
									<option value="Nauru" <?php if ($output['country'] == 'Nauru') {
										echo 'selected="selected"';
									} ?>>Nauru</option>
									<option value="Nepal" <?php if ($output['country'] == 'Nepal') {
										echo 'selected="selected"';
									} ?>>Nepal</option>
									<option value="Netherlands" <?php if ($output['country'] == 'Netherlands') {
										echo 'selected="selected"';
									} ?>>Netherlands</option>
									<option value="Netherlands Antilles" <?php if ($output['country'] == 'Netherlands Antilles') {
										echo 'selected="selected"';
									} ?>>Netherlands Antilles</option>
									<option value="New Caledonia" <?php if ($output['country'] == 'New Caledonia') {
										echo 'selected="selected"';
									} ?>>New Caledonia</option>
									<option value="New Zealand" <?php if ($output['country'] == 'New Zealand') {
										echo 'selected="selected"';
									} ?>>New Zealand</option>
									<option value="Nicaragua" <?php if ($output['country'] == 'Nicaragua') {
										echo 'selected="selected"';
									} ?>>Nicaragua</option>
									<option value="Niger" <?php if ($output['country'] == 'Niger') {
										echo 'selected="selected"';
									} ?>>Niger</option>
									<option value="Nigeria" <?php if ($output['country'] == 'Nigeria') {
										echo 'selected="selected"';
									} ?>>Nigeria</option>
									<option value="Niue" <?php if ($output['country'] == 'Niue') {
										echo 'selected="selected"';
									} ?>>Niue</option>
									<option value="Norfolk Island" <?php if ($output['country'] == 'Norfolk Island') {
										echo 'selected="selected"';
									} ?>>Norfolk Island</option>
									<option value="Northern Mariana Islands" <?php if ($output['country'] == 'Northern Mariana Islands') {
										echo 'selected="selected"';
									} ?>
										>Northern Mariana Islands</option>
									<option value="Norway" <?php if ($output['country'] == 'Norway') {
										echo 'selected="selected"';
									} ?>>Norway</option>
									<option value="Oman" <?php if ($output['country'] == 'Oman') {
										echo 'selected="selected"';
									} ?>>Oman</option>
									<option value="Pakistan" <?php if ($output['country'] == 'Pakistan') {
										echo 'selected="selected"';
									} ?>>Pakistan</option>
									<option value="Palau" <?php if ($output['country'] == 'Palau') {
										echo 'selected="selected"';
									} ?>>Palau</option>
									<option value="Palestinian Territory, Occupied" <?php if ($output['country'] == 'Palestinian Territory, Occupied') {
										echo 'selected="selected"';
									} ?>>Palestinian Territory, Occupied</option>
									<option value="Panama" <?php if ($output['country'] == 'Panama') {
										echo 'selected="selected"';
									} ?>>Panama</option>
									<option value="Papua New Guinea" <?php if ($output['country'] == 'Papua New Guinea') {
										echo 'selected="selected"';
									} ?>>Papua New Guinea</option>
									<option value="Paraguay" <?php if ($output['country'] == 'Paraguay') {
										echo 'selected="selected"';
									} ?>>Paraguay</option>
									<option value="Peru" <?php if ($output['country'] == 'Peru') {
										echo 'selected="selected"';
									} ?>>Peru</option>
									<option value="Philippines" <?php if ($output['country'] == 'Philippines') {
										echo 'selected="selected"';
									} ?>>Philippines</option>
									<option value="Pitcairn" <?php if ($output['country'] == 'Pitcairn') {
										echo 'selected="selected"';
									} ?>>Pitcairn</option>
									<option value="Poland" <?php if ($output['country'] == 'Poland') {
										echo 'selected="selected"';
									} ?>>Poland</option>
									<option value="Portugal" <?php if ($output['country'] == 'Portugal') {
										echo 'selected="selected"';
									} ?>>Portugal</option>
									<option value="Puerto Rico" <?php if ($output['country'] == 'Puerto Rico') {
										echo 'selected="selected"';
									} ?>>Puerto Rico</option>
									<option value="Qatar" <?php if ($output['country'] == 'Qatar') {
										echo 'selected="selected"';
									} ?>>Qatar</option>
									<option value="Reunion" <?php if ($output['country'] == 'Reunion') {
										echo 'selected="selected"';
									} ?>>Reunion</option>
									<option value="Romania" <?php if ($output['country'] == 'Romania') {
										echo 'selected="selected"';
									} ?>>Romania</option>
									<option value="Russian Federation" <?php if ($output['country'] == 'Russian Federation') {
										echo 'selected="selected"';
									} ?>>Russian Federation</option>
									<option value="Rwanda" <?php if ($output['country'] == 'Rwanda') {
										echo 'selected="selected"';
									} ?>>Rwanda</option>
									<option value="Saint Helena" <?php if ($output['country'] == 'Saint Helena') {
										echo 'selected="selected"';
									} ?>>Saint Helena</option>
									<option value="Saint Kitts and Nevis" <?php if ($output['country'] == 'Saint Kitts and Nevis') {
										echo 'selected="selected"';
									} ?>
										>Saint Kitts and Nevis</option>
									<option value="Saint Lucia" <?php if ($output['country'] == 'Saint Lucia') {
										echo 'selected="selected"';
									} ?>>Saint Lucia</option>
									<option value="Saint Pierre and Miquelon" <?php if ($output['country'] == 'Saint Pierre and Miquelon') {
										echo 'selected="selected"';
									} ?>>Saint Pierre and Miquelon</option>
									<option value="Saint Vincent and The Grenadines" <?php if ($output['country'] == 'Saint Vincent and The Grenadines') {
										echo 'selected="selected"';
									} ?>>Saint Vincent and The Grenadines</option>
									<option value="Samoa" <?php if ($output['country'] == 'Samoa') {
										echo 'selected="selected"';
									} ?>>Samoa</option>
									<option value="San Marino" <?php if ($output['country'] == 'San Marino') {
										echo 'selected="selected"';
									} ?>>San Marino</option>
									<option value="Sao Tome and Principe" <?php if ($output['country'] == 'Sao Tome and Principe') {
										echo 'selected="selected"';
									} ?>
										>Sao Tome and Principe</option>
									<option value="Saudi Arabia" <?php if ($output['country'] == 'Saudi Arabia') {
										echo 'selected="selected"';
									} ?>>Saudi Arabia</option>
									<option value="Senegal" <?php if ($output['country'] == 'Senegal') {
										echo 'selected="selected"';
									} ?>>Senegal</option>
									<option value="Serbia and Montenegro" <?php if ($output['country'] == 'Serbia and Montenegro') {
										echo 'selected="selected"';
									} ?>
										>Serbia and Montenegro</option>
									<option value="Seychelles" <?php if ($output['country'] == 'Seychelles') {
										echo 'selected="selected"';
									} ?>>Seychelles</option>
									<option value="Sierra Leone" <?php if ($output['country'] == 'Sierra Leone') {
										echo 'selected="selected"';
									} ?>>Sierra Leone</option>
									<option value="Singapore" <?php if ($output['country'] == 'Singapore') {
										echo 'selected="selected"';
									} ?>>Singapore</option>
									<option value="Slovakia" <?php if ($output['country'] == 'Slovakia') {
										echo 'selected="selected"';
									} ?>>Slovakia</option>
									<option value="Slovenia" <?php if ($output['country'] == 'Slovenia') {
										echo 'selected="selected"';
									} ?>>Slovenia</option>
									<option value="Solomon Islands" <?php if ($output['country'] == 'Solomon Islands') {
										echo 'selected="selected"';
									} ?>>Solomon Islands</option>
									<option value="Somalia" <?php if ($output['country'] == 'Somalia') {
										echo 'selected="selected"';
									} ?>>Somalia</option>
									<option value="South Africa" <?php if ($output['country'] == 'South Africa') {
										echo 'selected="selected"';
									} ?>>South Africa</option>
									<option value="South Georgia and The South Sandwich Islands" <?php if ($output['country'] == 'South Georgia and The South Sandwich Islands') {
										echo 'selected="selected"';
									} ?>>South Georgia and The South Sandwich Islands
									</option>
									<option value="Spain" <?php if ($output['country'] == 'Spain') {
										echo 'selected="selected"';
									} ?>>Spain</option>
									<option value="Sri Lanka" <?php if ($output['country'] == 'Sri Lanka') {
										echo 'selected="selected"';
									} ?>>Sri Lanka</option>
									<option value="Sudan" <?php if ($output['country'] == 'Sudan') {
										echo 'selected="selected"';
									} ?>>Sudan</option>
									<option value="Suriname" <?php if ($output['country'] == 'Suriname') {
										echo 'selected="selected"';
									} ?>>Suriname</option>
									<option value="Svalbard and Jan Mayen" <?php if ($output['country'] == 'Svalbard and Jan Mayen') {
										echo 'selected="selected"';
									} ?>
										>Svalbard and Jan Mayen</option>
									<option value="Swaziland" <?php if ($output['country'] == 'Swaziland') {
										echo 'selected="selected"';
									} ?>>Swaziland</option>
									<option value="Sweden" <?php if ($output['country'] == 'Sweden') {
										echo 'selected="selected"';
									} ?>>Sweden</option>
									<option value="Switzerland" <?php if ($output['country'] == 'Switzerland') {
										echo 'selected="selected"';
									} ?>>Switzerland</option>
									<option value="Syrian Arab Republic" <?php if ($output['country'] == 'Syrian Arab Republic') {
										echo 'selected="selected"';
									} ?>>Syrian Arab Republic</option>
									<option value="Taiwan, Province of China" <?php if ($output['country'] == 'Taiwan, Province of China') {
										echo 'selected="selected"';
									} ?>>Taiwan, Province of China</option>
									<option value="Tajikistan" <?php if ($output['country'] == 'Tajikistan') {
										echo 'selected="selected"';
									} ?>>Tajikistan</option>
									<option value="Tanzania, United Republic of" <?php if ($output['country'] == 'Tanzania, United Republic of') {
										echo 'selected="selected"';
									} ?>>Tanzania, United Republic of</option>
									<option value="Thailand" <?php if ($output['country'] == 'Thailand') {
										echo 'selected="selected"';
									} ?>>Thailand</option>
									<option value="Timor-leste" <?php if ($output['country'] == 'Timor-leste') {
										echo 'selected="selected"';
									} ?>>Timor-leste</option>
									<option value="Togo" <?php if ($output['country'] == 'Togo') {
										echo 'selected="selected"';
									} ?>>Togo</option>
									<option value="Tokelau" <?php if ($output['country'] == 'Tokelau') {
										echo 'selected="selected"';
									} ?>>Tokelau</option>
									<option value="Tonga" <?php if ($output['country'] == 'Tonga') {
										echo 'selected="selected"';
									} ?>>Tonga</option>
									<option value="Trinidad and Tobago" <?php if ($output['country'] == 'Trinidad and Tobago') {
										echo 'selected="selected"';
									} ?>>Trinidad and Tobago</option>
									<option value="Tunisia" <?php if ($output['country'] == 'Tunisia') {
										echo 'selected="selected"';
									} ?>>Tunisia</option>
									<option value="Turkey" <?php if ($output['country'] == 'Turkey') {
										echo 'selected="selected"';
									} ?>>Turkey</option>
									<option value="Turkmenistan" <?php if ($output['country'] == 'Turkmenistan') {
										echo 'selected="selected"';
									} ?>>Turkmenistan</option>
									<option value="Turks and Caicos Islands" <?php if ($output['country'] == 'Turks and Caicos Islands') {
										echo 'selected="selected"';
									} ?>
										>Turks and Caicos Islands</option>
									<option value="Tuvalu" <?php if ($output['country'] == 'Tuvalu') {
										echo 'selected="selected"';
									} ?>>Tuvalu</option>
									<option value="Uganda" <?php if ($output['country'] == 'Uganda') {
										echo 'selected="selected"';
									} ?>>Uganda</option>
									<option value="Ukraine" <?php if ($output['country'] == 'Ukraine') {
										echo 'selected="selected"';
									} ?>>Ukraine</option>
									<option value="United Arab Emirates" <?php if ($output['country'] == 'United Arab Emirates') {
										echo 'selected="selected"';
									} ?>>United Arab Emirates</option>
									<option value="United Kingdom" <?php if ($output['country'] == 'United Kingdom') {
										echo 'selected="selected"';
									} ?>>United Kingdom</option>
									<option value="United States" <?php if ($output['country'] == 'United States') {
										echo 'selected="selected"';
									} ?>>United States</option>
									<option value="United States Minor Outlying Islands" <?php if ($output['country'] == 'United States Minor Outlying Islands') {
										echo 'selected="selected"';
									} ?>>United States Minor Outlying Islands</option>
									<option value="Uruguay" <?php if ($output['country'] == 'Uruguay') {
										echo 'selected="selected"';
									} ?>>Uruguay</option>
									<option value="Uzbekistan" <?php if ($output['country'] == 'Uzbekistan') {
										echo 'selected="selected"';
									} ?>>Uzbekistan</option>
									<option value="Vanuatu" <?php if ($output['country'] == 'Vanuatu') {
										echo 'selected="selected"';
									} ?>>Vanuatu</option>
									<option value="Venezuela" <?php if ($output['country'] == 'Venezuela') {
										echo 'selected="selected"';
									} ?>>Venezuela</option>
									<option value="Viet Nam" <?php if ($output['country'] == 'Viet Nam') {
										echo 'selected="selected"';
									} ?>>Viet Nam</option>
									<option value="Virgin Islands, British" <?php if ($output['country'] == 'Virgin Islands, British') {
										echo 'selected="selected"';
									} ?>
										>Virgin Islands, British</option>
									<option value="Virgin Islands, U.S." <?php if ($output['country'] == 'Virgin Islands, U.S.') {
										echo 'selected="selected"';
									} ?>>Virgin Islands, U.S.</option>
									<option value="Wallis and Futuna" <?php if ($output['country'] == 'Wallis and Futuna') {
										echo 'selected="selected"';
									} ?>>Wallis and Futuna</option>
									<option value="Western Sahara" <?php if ($output['country'] == 'Western Sahara') {
										echo 'selected="selected"';
									} ?>>Western Sahara</option>
									<option value="Yemen" <?php if ($output['country'] == 'Yemen') {
										echo 'selected="selected"';
									} ?>>Yemen</option>
									<option value="Zambia" <?php if ($output['country'] == 'Zambia') {
										echo 'selected="selected"';
									} ?>>Zambia</option>
									<option value="Zimbabwe" <?php if ($output['country'] == 'Zimbabwe') {
										echo 'selected="selected"';
									} ?>>Zimbabwe</option>
									</select>
								</div>
							</td>
						</tr>
						<tr>
							<td>
								<div class="report">Reporting Criteria</div>
							</td>
						</tr>
						<tr>
							<td>
								<div class="report_section">
									<div class="title_ck">
										Folder
									</div>
									<div class="checkbx"><input type="checkbox" name="folder" <? if ($output['folder'] != "") { ?> checked="checked"
										<? } ?> value="folder" />
									</div>
									<div class="title_ck">
										Sub-Folder
									</div>
									<div class="checkbx"><input type="checkbox" name="subfolder" <? if ($output['subfolder'] != "") { ?> checked="checked"
										<? } ?> value="subfolder" />
									</div>
									<div class="title_ck">
										Other
									</div>
									<div class="checkbx"><input type="checkbox" name="other" <? if ($output['otherfillter'] != "") { ?> checked="checked"
										<? } ?> value="other" />
									</div>
								</div>
							</td>
						</tr>
						<tr>
							<td>
								<div class="submit"><input type="submit" name="sub" value="SUBMIT" /></div>
							</td>

						</tr>
					</table>
			</div>
		</div>
	<? } ?>
</body>

</html>