<a class="anchor" id="contrats"></a>
<section class="sectionBloc">
	<h2>Contrats</h2>
	<div class="grilleRh">
		<div>
			<table class="tableSimple">
				<thead>
					<tr>
						<th>Salarie</th>
						<th>Type</th>
						<th>Debut</th>
						<th>Fin</th>
						<th>Salaire brut</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ($contrats as $contrat) { ?>
					<tr>
						<td><?php echo h($intervenantsParId[$contrat->intervenantId]->getNomComplet() ?? '-'); ?></td>
						<td><?php echo h($contrat->typeContrat); ?></td>
						<td><?php echo h(formatDateFr($contrat->dateDebut)); ?></td>
						<td><?php echo h(formatDateFr($contrat->dateFin)); ?></td>
						<td><?php echo h(formatMontant($contrat->salaireBrut)); ?></td>
						<td class="actionsCellule">
							<a href="index.php?m2lMP=editerContrat&id=<?php echo h((string) $contrat->id); ?>">Modifier</a>
							<form method="post" action="index.php?m2lMP=intervenants">
								<input type="hidden" name="action" value="deleteContrat">
								<input type="hidden" name="id" value="<?php echo h((string) $contrat->id); ?>">
								<button type="submit" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
							</form>
						</td>
					</tr>
				<?php } ?>
				</tbody>
			</table>
		</div>
		<div>
			<form method="post" action="index.php?m2lMP=intervenants" class="formBloc">
				<h3>Ajouter un contrat</h3>
				<input type="hidden" name="action" value="saveContrat">
				<input type="hidden" name="id" value="">
				<label>Salarie
					<select name="intervenant_id" required>
						<option value="">Choisir</option>
						<?php foreach ($employes as $employe) { ?>
							<option value="<?php echo h((string) $employe->id); ?>">
								<?php echo h($employe->getNomComplet()); ?>
							</option>
						<?php } ?>
					</select>
				</label>
				<label>Type de contrat
					<input type="text" name="type_contrat" value="" required>
				</label>
				<label>Date de debut
					<input type="date" name="date_debut" value="" required>
				</label>
				<label>Date de fin
					<input type="date" name="date_fin" value="">
				</label>
				<label>Temps de travail
					<input type="text" name="temps_travail" value="" placeholder="35h / temps plein">
				</label>
				<label>Salaire brut mensuel
					<input type="number" step="0.01" min="0" name="salaire_brut" value="" required>
				</label>
				<label>Commentaire
					<textarea name="commentaire" rows="4"></textarea>
				</label>
				<button type="submit">Enregistrer</button>
			</form>
		</div>
	</div>
</section>
