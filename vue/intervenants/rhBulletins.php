<a class="anchor" id="bulletins"></a>
<section class="sectionBloc">
	<h2>Bulletins de salaire</h2>
	<div class="grilleRh">
		<div>
			<table class="tableSimple">
				<thead>
					<tr>
						<th>Periode</th>
						<th>Salarie</th>
						<th>Contrat</th>
						<th>Depot</th>
						<th>PDF</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ($bulletins as $bulletin) { ?>
					<?php $contrat = $contratsParId[$bulletin->contratId] ?? null; ?>
					<tr>
						<td><?php echo h($bulletin->getPeriode()); ?></td>
						<td><?php echo h(($intervenantsParId[$contrat->intervenantId]->getNomComplet() ?? '-')); ?></td>
						<td>#<?php echo h((string) $bulletin->contratId); ?></td>
						<td><?php echo h(formatDateFr($bulletin->dateUpload)); ?></td>
						<td><a href="telechargerBulletin.php?id=<?php echo h((string) $bulletin->id); ?>" target="_blank">Consulter</a></td>
						<td class="actionsCellule">
							<form method="post" action="index.php?m2lMP=intervenants">
								<input type="hidden" name="action" value="deleteBulletin">
								<input type="hidden" name="id" value="<?php echo h((string) $bulletin->id); ?>">
								<button type="submit" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
							</form>
						</td>
					</tr>
				<?php } ?>
				</tbody>
			</table>
		</div>
		<div>
			<form method="post" action="index.php?m2lMP=intervenants" class="formBloc" enctype="multipart/form-data">
				<h3>Deposer un bulletin PDF</h3>
				<input type="hidden" name="action" value="addBulletin">
				<label>Contrat
					<select name="contrat_id" required>
						<option value="">Choisir</option>
						<?php foreach ($contrats as $contrat) { ?>
							<option value="<?php echo h((string) $contrat->id); ?>">
								#<?php echo h((string) $contrat->id); ?> - <?php echo h($intervenantsParId[$contrat->intervenantId]->getNomComplet() ?? '-'); ?>
							</option>
						<?php } ?>
					</select>
				</label>
				<label>Mois
					<input type="number" name="mois" min="1" max="12" required>
				</label>
				<label>Annee
					<input type="number" name="annee" min="2020" max="2100" required>
				</label>
				<label>Fichier PDF
					<input type="file" name="fichier_pdf" accept="application/pdf" required>
				</label>
				<button type="submit">Uploader</button>
			</form>
		</div>
	</div>
</section>
