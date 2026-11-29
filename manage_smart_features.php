<?php
require_once __DIR__."/manage_smart_features_db.php";
require_once __DIR__."/file_upload.php";
require_once __DIR__."/admin_table_actions.php";
$formValue = static fn(string $key): string => is_string($form[$key] ?? null) ? $form[$key] : "";
?>
<!DOCTYPE html>
<html lang = "en">
	<head >
		<meta charset = "utf-8">
		<meta name = "viewport" content = "width=device-width, initial-scale=1">
		<title >Manage Smart Features | Boardgame Hub</title >
		<link rel = "icon" href = "img/logo/logo.ico">
		<link rel = "stylesheet" href = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
		<link
			rel = "stylesheet"
			href = "https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
		>
		<link rel = "stylesheet" href = "style/admin_theme.css?v=<?= filemtime(__DIR__."/style/admin_theme.css") ?>">
		<link
			rel = "stylesheet"
			href = "style/admin_pagination.css?v=2"
		>
		<link
			rel = "stylesheet"
			href = "style/file_upload.css?v=<?= filemtime(__DIR__."/style/file_upload.css") ?>"
		>
		<link
			rel = "stylesheet"
			href = "style/manage_smart_features.css?v=<?= filemtime(__DIR__."/style/manage_smart_features.css") ?>"
		>
	</head >
	<body >
	<?php include __DIR__."/admin_nav.php"; ?>
	<main class = "container py-5 admin-form-gap">
		<h1 >Manage Smart Features</h1 >
		<p >
			<a class = "btn admin-back-button" href = "main_menu_admin.php">Back to Admin Menu</a >
		</p >
		<nav class = "admin-community-tabs" aria-label = "Smart Feature status filters">
			<?php foreach ( $smartFeatureStatuses as $filterStatus ): ?>
				<a
					class = "admin-community-tab<?= $status === $filterStatus ? ' active' : '' ?>"
					href = "manage_smart_features.php?status=<?= adminEscape($filterStatus) ?>"
					<?= $status === $filterStatus ? 'aria-current="page"' : '' ?>
				><?= adminEscape(ucfirst($filterStatus)) ?></a >
			<?php endforeach; ?>
		</nav >
		<?php if ( $error !== "" ): ?>
			<div class = "alert alert-danger" role = "alert"><?= adminEscape($error) ?></div >
		<?php endif; ?>
		<?php if ( $notice !== "" ): ?>
			<div class = "alert alert-success" role = "status"><?= adminEscape($notice) ?></div >
		<?php endif; ?>

		<?php if ( $showEditForm && $submission !== null ): ?>
			<section class = "admin-panel admin-disclosure mt-4 smart-feature-edit-panel">
				<div class = "admin-disclosure-header">
					<div >
						<span class = "admin-disclosure-title">Edit submission #<?= (int)$submission["id"] ?></span >
						<span class = "admin-disclosure-subtitle">Enter game details and submission attachments</span >
					</div >
					<a
						class = "smart-feature-edit-close"
						href = "manage_smart_features.php?status=<?= adminEscape($status) ?>"
						aria-label = "Close edit form"
						title = "Close"
					>
						<i class = "bi bi-x-lg" aria-hidden = "true"></i >
					</a >
				</div >
				<form
					method = "post"
					enctype = "multipart/form-data"
					class = "admin-disclosure-content"
				>
					<input
						type = "hidden"
						name = "token"
						value = "<?= adminEscape(adminToken()) ?>"
					>
					<input
						type = "hidden"
						name = "action"
						value = "edit"
					>
					<input
						type = "hidden"
						name = "id"
						value = "<?= (int)$submission["id"] ?>"
					>
					<input
						type = "hidden"
						name = "status_filter"
						value = "<?= adminEscape($status) ?>"
					>
					<input
						type = "hidden"
						name = "remove_image"
						id = "remove-smart-feature-image"
						value = "<?= ($_POST['remove_image'] ?? '0') === '1' ? '1' : '0' ?>"
					>
					<input
						type = "hidden"
						name = "remove_pdf"
						id = "remove-smart-feature-pdf"
						value = "<?= ($_POST['remove_pdf'] ?? '0') === '1' ? '1' : '0' ?>"
					>
					<div class = "admin-post-form-grid">
						<section
							class = "admin-post-form-section"
							aria-labelledby = "basic-details-title"
						>
							<h3 id = "basic-details-title">Basic Details</h3 >
							<div >
								<label
									class = "form-label"
									for = "smart-feature-name"
								>Game name
								</label >
								<input
									class = "form-control"
									id = "smart-feature-name"
									name = "item_name"
									maxlength = "50"
									value = "<?= adminEscape($formValue("item_name")) ?>"
									required
								>
							</div >
							<div >
								<label
									class = "form-label"
									for = "smart-feature-category"
								>Category
								</label >
								<input
									class = "form-control"
									id = "smart-feature-category"
									name = "item_category"
									maxlength = "50"
									value = "<?= adminEscape($formValue("item_category")) ?>"
									required
								>
							</div >
							<div >
								<label
									class = "form-label"
									for = "smart-feature-players"
								>Players
								</label >
								<input
									class = "form-control"
									id = "smart-feature-players"
									name = "players"
									maxlength = "50"
									value = "<?= adminEscape($formValue("players")) ?>"
									placeholder = "e.g. 2-4 players"
								>
							</div >
							<div >
								<label
									class = "form-label"
									for = "smart-feature-duration"
								>Duration
								</label >
								<input
									class = "form-control"
									id = "smart-feature-duration"
									name = "duration"
									maxlength = "50"
									value = "<?= adminEscape($formValue("duration")) ?>"
									placeholder = "e.g. 30-60 minutes"
								>
							</div >
						</section >
						<section
							class = "admin-post-form-section"
							aria-labelledby = "content-attachments-title"
						>
							<h3 id = "content-attachments-title">Content &amp; Attachments</h3 >
							<div >
								<label
									class = "form-label"
									for = "smart-feature-description"
								>Description
								</label >
								<textarea
									class = "form-control"
									id = "smart-feature-description"
									name = "item_description"
									rows = "4"
									maxlength = "65535"
								><?= adminEscape($formValue("item_description")) ?></textarea >
							</div >
							<div >
								<label
									class = "form-label"
									for = "smart-feature-image"
								>Game image
									<span class = "text-muted">(optional)</span >
								</label >
								<?php
								$imagePreview = ($_POST["remove_image"] ?? "0") === "1"
									? null
									: smartFeatureAdminAsset($submission["item_image"], "image");
								renderFileUpload(
									[
										"id" => "smart-feature-image",
										"name" => "item_image",
										"label" => "Game Image",
										"accept" => "image/jpeg,image/png",
										"kind" => "image",
										"types" => "JPG, JPEG and PNG images only",
										"max_size" => "maximum 5MB",
										"current_url" => $imagePreview ?? "",
										"current_name" => $imagePreview !== null ? basename($imagePreview) : "",
										"allow_delete" => true,
										"delete_target" => "remove-smart-feature-image"
									]
								);
								?>
							</div >
							<div >
								<label
									class = "form-label"
									for = "smart-feature-pdf"
								>Description PDF
									<span class = "text-muted">(optional)</span >
								</label >
								<?php
								$pdfPreview = ($_POST["remove_pdf"] ?? "0") === "1"
									? null
									: smartFeatureAdminAsset($submission["description_file"], "pdf");
								renderFileUpload(
									[
										"id" => "smart-feature-pdf",
										"name" => "description_file",
										"label" => "PDF Description",
										"accept" => "application/pdf",
										"kind" => "file",
										"types" => "PDF files only",
										"max_size" => "maximum 7MB",
										"current_url" => $pdfPreview ?? "",
										"current_name" => $pdfPreview !== null ? basename($pdfPreview) : "",
										"allow_delete" => true,
										"delete_target" => "remove-smart-feature-pdf"
									]
								);
								?>
							</div >
						</section >
					</div >
					<div class = "admin-post-form-actions">
						<button
							class = "btn admin-action"
							type = "submit"
						>Save Changes
						</button >
						<a
							class = "btn btn-outline-secondary"
							href = "manage_smart_features.php?status=<?= adminEscape($status) ?>"
						>Cancel
						</a >
					</div >
				</form >
			</section >
		<?php endif; ?>

		<section class = "admin-panel smart-feature-submissions" aria-labelledby = "smart-feature-submissions-heading">
			<h2 id = "smart-feature-submissions-heading" class = "h4"><?= adminEscape(
					ucfirst($status)
				) ?> submissions
			</h2 >
			<?php if ( !$smartFeatureSubmissions ): ?>
				<p class = "mb-0">No <?= adminEscape($status) ?> Smart Feature submissions.</p >
			<?php else: ?>
				<div class = "table-responsive">
					<table class = "table table-striped align-middle smart-feature-table">
						<thead >
						<tr >
							<th scope = "col">ID</th >
							<th scope = "col">Feature</th >
							<th scope = "col">Description</th >
							<th scope = "col">Players</th >
							<th scope = "col">Duration</th >
							<th scope = "col">Attachments</th >
							<th scope = "col">Actions</th >
						</tr >
						</thead >
						<tbody
							data-admin-pagination = "smart-features-pagination"
							data-admin-page-size = "5"
						>
						<?php foreach ( $smartFeatureSubmissions as $entry ): ?>
							<?php
							$image = smartFeatureAdminAsset($entry["item_image"], "image");
							$pdf = smartFeatureAdminAsset($entry["description_file"], "pdf");
							$badgeClass = match ($entry["status"]) {
								"approved" => "text-bg-success",
								"rejected" => "text-bg-danger",
								default => "text-bg-warning"
							};
							?>
							<tr >
								<td ><?= (int)$entry["id"] ?></td >
								<td class = "smart-feature-table-feature">
									<strong ><?= adminEscape($entry["item_name"]) ?></strong >
									<div class = "smart-feature-table-meta">
										<span class = "badge text-bg-light"><?= adminEscape(
												$entry["item_category"]
											) ?></span >
										<span class = "badge <?= $badgeClass ?>"><?= adminEscape(
												ucfirst($entry["status"])
											) ?></span >
									</div >
								</td >
								<td >
									<div class = "smart-feature-table-description">
										<?= $entry["item_description"] !== null && $entry["item_description"] !== ""
											? nl2br(adminEscape($entry["item_description"]))
											: '<span class="text-secondary">No description provided.</span>' ?>
									</div >
								</td >
								<td ><?= adminEscape($entry["players"] ?: "—") ?></td >
								<td ><?= adminEscape($entry["duration"] ?: "—") ?></td >
								<td >
									<div class = "smart-feature-table-attachments">
										<?php if ( $image !== null ): ?>
											<a
												class = "btn btn-sm btn-outline-secondary"
												href = "<?= adminEscape($image) ?>"
												target = "_blank"
												rel = "noopener"
												aria-label = "Open image for <?= adminEscape($entry["item_name"]) ?>"
											>
												<i class = "bi bi-image" aria-hidden = "true"></i >
												Image
											</a >
										<?php endif; ?>
										<?php if ( $pdf !== null ): ?>
											<a
												class = "btn btn-sm btn-outline-secondary"
												href = "<?= adminEscape($pdf) ?>"
												target = "_blank"
												rel = "noopener"
												aria-label = "Open PDF description for <?= adminEscape(
													$entry["item_name"]
												) ?>"
											>
												<i class = "bi bi-file-earmark-pdf" aria-hidden = "true"></i >
												PDF
											</a >
										<?php endif; ?>
										<?php if ( $image === null && $pdf === null ): ?>
											<span class = "text-secondary">None</span >
										<?php endif; ?>
									</div >
								</td >
								<td >
									<div class = "admin-actions admin-post-actions smart-feature-table-actions">
										<a
											class = "btn btn-sm btn-outline-primary"
											href = "manage_smart_features.php?status=<?= adminEscape(
												$status
											) ?>&amp;edit=<?= (int)$entry["id"] ?>"
										>Edit
										</a >
										<?php adminTableActions(
											"review",
											[ "id" => $entry["id"], "status" => $entry["status"], "subject" => $entry["item_name"] ]
										); ?>
										<?php adminTableActions(
											"delete_only",
											[
												"confirm" => "Delete this user-submitted Smart Feature?",
												"delete_action" => "delete",
												"id_field" => "id",
												"id" => $entry["id"]
											]
										); ?>
									</div >
								</td >
							</tr >
						<?php endforeach; ?>
						</tbody >
					</table >
				</div >
				<nav class = "admin-pagination" aria-label = "Smart feature submissions pagination">
					<ul id = "smart-features-pagination" class = "pagination justify-content-center mb-0"></ul >
				</nav >
			<?php endif; ?>
		</section >
	</main >
	<script src = "components/pagination.js?v=<?= filemtime(__DIR__."/components/pagination.js") ?>"></script >
	<script
		src = "components/admin_pagination.js?v=<?= filemtime(
			__DIR__."/components/admin_pagination.js"
		) ?>"
	></script >
	<script
		src = "components/file_upload.js?v=<?= filemtime(
			__DIR__."/components/file_upload.js"
		) ?>"
	></script >
	</body >
</html >
