<a class="anchor" id="intervenants"></a>
<section class="sectionBloc">
	<h2>Intervenants</h2>
	<div class="grilleRh">
		<div>
			<table class="tableSimple">
				<thead>
					<tr>
						<th>Nom</th>
						<th>Type</th>
						<th>Role</th>
						<th>Fonction</th>
						<th>Rattachement</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ($intervenants as $intervenant) { ?>
					<tr>
						<td><?php echo h($intervenant->getNomComplet()); ?></td>
						<td><?php echo h(libelleType($intervenant->typeIntervenant)); ?></td>
						<td><?php echo h(libelleRole($intervenant->roleConnexion)); ?></td>
						<td><?php echo h($fonctionsParId[$intervenant->fonctionId]->libelle ?? '-'); ?></td>
						<td><?php echo h($structuresParId[$intervenant->structureId]->getLibelleComplet() ?? '-'); ?></td>
						<td class="actionsCellule">
							<a href="index.php?m2lMP=editerIntervenant&id=<?php echo h((string) $intervenant->id); ?>">Modifier</a>
							<form method="post" action="index.php?m2lMP=intervenants">
								<input type="hidden" name="action" value="deleteIntervenant">
								<input type="hidden" name="id" value="<?php echo h((string) $intervenant->id); ?>">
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
				<h3>Ajouter un intervenant</h3>
				<input type="hidden" name="action" value="saveIntervenant">
				<input type="hidden" name="id" value="">
				<label>Nom
					<input type="text" name="nom" value="" required>
				</label>
				<label>Prenom
					<input type="text" name="prenom" value="" required>
				</label>
				<label>E-mail
					<input type="email" name="email" value="" required>
				</label>
				<label>Telephone
					<input type="text" name="telephone" value="">
				</label>
				<label>Adresse
					<textarea name="adresse" rows="3"></textarea>
				</label>
				<label>Type d'intervenant
					<select name="type_intervenant" required>
						<option value="">Choisir</option>
						<option value="salarie">Salarie</option>
						<option value="benevole">Benevole</option>
					</select>
				</label>
				<label>Role de connexion
					<select name="role_connexion" required>
						<option value="">Choisir</option>
						<option value="responsable_rh">Responsable RH</option>
						<option value="salarie">Salarie</option>
						<option value="benevole">Benevole</option>
					</select>
				</label>
				<label>Login
					<input type="text" name="login" value="" required>
				</label>
				<label>Mot de passe
					<input type="password" name="mot_de_passe" value="">
				</label>
				<label>Fonction
					<select name="fonction_id" required>
						<option value="">Choisir</option>
						<?php foreach ($fonctions as $fonction) { ?>
							<option value="<?php echo h((string) $fonction->id); ?>">
								<?php echo h($fonction->libelle); ?>
							</option>
						<?php } ?>
					</select>
				</label>
				<label>Rattachement
					<select name="structure_id" required>
						<option value="">Choisir</option>
						<?php foreach ($structures as $structure) { ?>
							<option value="<?php echo h((string) $structure->id); ?>">
								<?php echo h($structure->getLibelleComplet()); ?>
							</option>
						<?php } ?>
					</select>
				</label>
				<label>Date d'arrivee
					<input type="date" name="date_arrivee" value="">
				</label>
				<label class="checkboxLigne">
					<input type="checkbox" name="actif" checked>
					Compte actif
				</label>
				<button type="submit">Enregistrer</button>
			</form>
		</div>
	</div>
</section>
