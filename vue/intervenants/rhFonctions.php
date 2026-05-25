<a class="anchor" id="fonctions"></a>
<section class="sectionBloc">
	<h2>Fonctions</h2>
	<div class="grilleRh">
		<div>
			<table class="tableSimple">
				<thead>
					<tr>
						<th>Libelle</th>
						<th>Description</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ($fonctions as $fonction) { ?>
					<tr>
						<td><?php echo h($fonction->libelle); ?></td>
						<td><?php echo h($fonction->description); ?></td>
						<td class="actionsCellule">
							<a href="index.php?m2lMP=editerFonction&id=<?php echo h((string) $fonction->id); ?>">Modifier</a>
							<form method="post" action="index.php?m2lMP=intervenants">
								<input type="hidden" name="action" value="deleteFonction">
								<input type="hidden" name="id" value="<?php echo h((string) $fonction->id); ?>">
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
				<h3>Ajouter une fonction</h3>
				<input type="hidden" name="action" value="saveFonction">
				<input type="hidden" name="id" value="">
				<label>Libelle
					<input type="text" name="libelle" value="" required>
				</label>
				<label>Description
					<textarea name="description" rows="4"></textarea>
				</label>
				<button type="submit">Enregistrer</button>
			</form>
		</div>
	</div>
</section>
