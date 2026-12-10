<?php
use Wajhat\Cards\Card_Revisions;
use Wajhat\Cards\Invitation_Links;

defined( 'ABSPATH' ) || exit;
$share_url = isset( $record->share_token ) ? Invitation_Links::url( $record->share_token ) : '';
$revision = (int) ( $record->revision_count ?? 0 );
$messages = [
	'enabled'     => 'رابط الدعوة جاهز للمشاركة.',
	'disabled'    => 'أوقفت رابط الدعوة.',
	'saved'       => 'تم حفظ التعديل.',
	'unchanged'   => 'البيانات كما هي. ما انحسب عليك تعديل.',
	'limit'       => 'استخدمت التعديلين المتاحين لهذه البطاقة.',
	'conflict'    => 'تغيّرت البطاقة أثناء فتح الصفحة. راجع أحدث نسخة وحاول مرة ثانية.',
	'invalid'     => 'راجع حقول الدعوة وتأكد من إدخال تاريخ صحيح.',
	'unavailable' => 'تعذّر حفظ تغييرات البطاقة. حاول مرة ثانية.',
];
$target = $_GET['wajhat_item'] ?? null;
$result = $_GET['wajhat_result'] ?? null;
?>
<?php if ( is_string( $target ) && (string) $item_id === $target && is_string( $result ) && isset( $messages[ $result ] ) ) : ?>
	<p class="wajhat-card-management__notice" role="status"><?php echo esc_html( $messages[ $result ] ); ?></p>
<?php endif; ?>
<div class="wajhat-card-management">
	<h4>مشاركة الدعوة</h4>
	<?php if ( $share_url ) : ?>
		<label class="wajhat-card-management__field">
			<span>رابط الدعوة للضيوف</span>
			<input type="url" readonly dir="ltr" value="<?php echo esc_attr( $share_url ); ?>" data-wajhat-share-url>
		</label>
		<div class="wajhat-download-actions">
			<a class="button" href="<?php echo esc_url( Invitation_Links::whatsapp( $share_url ) ); ?>" target="_blank" rel="noopener noreferrer">مشاركة عبر واتساب</a>
			<button class="button" type="button" data-wajhat-copy hidden>نسخ الرابط</button>
		</div>
		<p role="status" data-wajhat-copy-status></p>
	<?php else : ?>
		<p>يقدر أي شخص معه الرابط يشوف تفاصيل الدعوة. تقدر توقف الرابط في أي وقت.</p>
	<?php endif; ?>
	<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<?php require __DIR__ . '/invitation-action-fields.php'; ?>
		<?php if ( $share_url ) : ?>
			<button class="wajhat-card-management__quiet" type="submit" name="wajhat_intent" value="disable">إيقاف الرابط</button>
		<?php else : ?>
			<button class="button" type="submit" name="wajhat_intent" value="enable">إنشاء رابط الدعوة</button>
		<?php endif; ?>
	</form>
	<?php if ( $revision < Card_Revisions::LIMIT ) : ?>
		<details class="wajhat-card-management__edit">
			<summary>تعديل البطاقة</summary>
			<p><?php echo esc_html( 0 === $revision ? 'باقي لك تعديلان لهذه البطاقة.' : 'باقي لك تعديل واحد لهذه البطاقة.' ); ?></p>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="wajhat-card-management__fields">
				<?php require __DIR__ . '/invitation-action-fields.php'; ?>
				<input type="hidden" name="revision" value="<?php echo esc_attr( $revision ); ?>">
				<?php
				$demo = false;
				$values = $fields;
				require __DIR__ . '/card-fields.php';
				if ( 2 === $version ) {
					require __DIR__ . '/editor-controls.php';
				}
				?>
				<button class="button" type="submit" name="wajhat_intent" value="edit">حفظ التعديل</button>
			</form>
		</details>
	<?php else : ?>
		<p>استخدمت التعديلين المتاحين لهذه البطاقة.</p>
	<?php endif; ?>
</div>
