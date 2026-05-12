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
							<a href="index.php?m2lMP=intervenants&edition=fonction&id=<?php echo h((string) $fonction->id); ?>">Modifier</a>
							<form method="post" action="index.php?m2lMP=intervenants">
								<input type="hidden" name="action" value="deleteFonction">
								<input type="hidden" name="id" value="<?php echo h((string) $fonction->id); ?>">
								<button type="submit">Supprimer</button>
							</form>
						</td>
					</tr>
				<?php } ?>
				</tbody>
			</table>
		</div>
		<div>
			<form method="post" action="index.php?m2lMP=intervenants" class="formBloc">
				<h3><?php echo $fonctionEdition instanceof Fonction ? 'Modifier une fonction' : 'Ajouter une fonction'; ?></h3>
				<input type="hidden" name="action" value="saveFonction">
				<input type="hidden" name="id" value="<?php echo h((string) ($fonctionEdition->id ?? '')); ?>">
				<label>Libelle
					<input type="text" name="libelle" value="<?php echo h($fonctionEdition->libelle ?? ''); ?>" required>
				</label>
				<label>Description
					<textarea name="description" rows="4"><?php echo h($fonctionEdition->description ?? ''); ?></textarea>
				</label>
				<button type="submit">Enregistrer</button>
			</form>
		</div>
	</div>
</section>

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
							<a href="index.php?m2lMP=intervenants&edition=intervenant&id=<?php echo h((string) $intervenant->id); ?>">Modifier</a>
							<form method="post" action="index.php?m2lMP=intervenants">
								<input type="hidden" name="action" value="deleteIntervenant">
								<input type="hidden" name="id" value="<?php echo h((string) $intervenant->id); ?>">
								<button type="submit">Supprimer</button>
							</form>
						</td>
					</tr>
				<?php } ?>
				</tbody>
			</table>
		</div>
		<div>
			<form method="post" action="index.php?m2lMP=intervenants" class="formBloc">
				<h3><?php echo $intervenantEdition instanceof Intervenant ? 'Modifier un intervenant' : 'Ajouter un intervenant'; ?></h3>
				<input type="hidden" name="action" value="saveIntervenant">
				<input type="hidden" name="id" value="<?php echo h((string) ($intervenantEdition->id ?? '')); ?>">
				<label>Nom
					<input type="text" name="nom" value="<?php echo h($intervenantEdition->nom ?? ''); ?>" required>
				</label>
				<label>Prenom
					<input type="text" name="prenom" value="<?php echo h($intervenantEdition->prenom ?? ''); ?>" required>
				</label>
				<label>E-mail
					<input type="email" name="email" value="<?php echo h($intervenantEdition->email ?? ''); ?>" required>
				</label>
				<label>Telephone
					<input type="text" name="telephone" value="<?php echo h($intervenantEdition->telephone ?? ''); ?>">
				</label>
				<label>Adresse
					<textarea name="adresse" rows="3"><?php echo h($intervenantEdition->adresse ?? ''); ?></textarea>
				</label>
				<label>Type d'intervenant
					<select name="type_intervenant" required>
						<option value="">Choisir</option>
						<option value="salarie" <?php echo (($intervenantEdition->typeIntervenant ?? '') === 'salarie') ? 'selected' : ''; ?>>Salarie</option>
						<option value="benevole" <?php echo (($intervenantEdition->typeIntervenant ?? '') === 'benevole') ? 'selected' : ''; ?>>Benevole</option>
					</select>
				</label>
				<label>Role de connexion
					<select name="role_connexion" required>
						<option value="">Choisir</option>
						<option value="responsable_rh" <?php echo (($intervenantEdition->roleConnexion ?? '') === 'responsable_rh') ? 'selected' : ''; ?>>Responsable RH</option>
						<option value="salarie" <?php echo (($intervenantEdition->roleConnexion ?? '') === 'salarie') ? 'selected' : ''; ?>>Salarie</option>
						<option value="benevole" <?php echo (($intervenantEdition->roleConnexion ?? '') === 'benevole') ? 'selected' : ''; ?>>Benevole</option>
					</select>
				</label>
				<label>Login
					<input type="text" name="login" value="<?php echo h($intervenantEdition->login ?? ''); ?>" required>
				</label>
				<label>Mot de passe
					<input type="password" name="mot_de_passe" value="">
				</label>
				<label>Fonction
					<select name="fonction_id" required>
						<option value="">Choisir</option>
						<?php foreach ($fonctions as $fonction) { ?>
							<option value="<?php echo h((string) $fonction->id); ?>" <?php echo ((int) ($intervenantEdition->fonctionId ?? 0) === (int) $fonction->id) ? 'selected' : ''; ?>>
								<?php echo h($fonction->libelle); ?>
							</option>
						<?php } ?>
					</select>
				</label>
				<label>Rattachement
					<select name="structure_id" required>
						<option value="">Choisir</option>
						<?php foreach ($structures as $structure) { ?>
							<option value="<?php echo h((string) $structure->id); ?>" <?php echo ((int) ($intervenantEdition->structureId ?? 0) === (int) $structure->id) ? 'selected' : ''; ?>>
								<?php echo h($structure->getLibelleComplet()); ?>
							</option>
						<?php } ?>
					</select>
				</label>
				<label>Date d'arrivee
					<input type="date" name="date_arrivee" value="<?php echo h($intervenantEdition->dateArrivee ?? ''); ?>">
				</label>
				<label class="checkboxLigne">
					<input type="checkbox" name="actif" <?php echo (($intervenantEdition->actif ?? true) ? 'checked' : ''); ?>>
					Compte actif
				</label>
				<button type="submit">Enregistrer</button>
			</form>
		</div>
	</div>
</section>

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
							<a href="index.php?m2lMP=intervenants&edition=contrat&id=<?php echo h((string) $contrat->id); ?>">Modifier</a>
							<form method="post" action="index.php?m2lMP=intervenants">
								<input type="hidden" name="action" value="deleteContrat">
								<input type="hidden" name="id" value="<?php echo h((string) $contrat->id); ?>">
								<button type="submit">Supprimer</button>
							</form>
						</td>
					</tr>
				<?php } ?>
				</tbody>
			</table>
		</div>
		<div>
			<form method="post" action="index.php?m2lMP=intervenants" class="formBloc">
				<h3><?php echo $contratEdition instanceof Contrat ? 'Modifier un contrat' : 'Ajouter un contrat'; ?></h3>
				<input type="hidden" name="action" value="saveContrat">
				<input type="hidden" name="id" value="<?php echo h((string) ($contratEdition->id ?? '')); ?>">
				<label>Salarie
					<select name="intervenant_id" required>
						<option value="">Choisir</option>
						<?php foreach ($employes as $employe) { ?>
							<option value="<?php echo h((string) $employe->id); ?>" <?php echo ((int) ($contratEdition->intervenantId ?? 0) === (int) $employe->id) ? 'selected' : ''; ?>>
								<?php echo h($employe->getNomComplet()); ?>
							</option>
						<?php } ?>
					</select>
				</label>
				<label>Type de contrat
					<input type="text" name="type_contrat" value="<?php echo h($contratEdition->typeContrat ?? ''); ?>" required>
				</label>
				<label>Date de debut
					<input type="date" name="date_debut" value="<?php echo h($contratEdition->dateDebut ?? ''); ?>" required>
				</label>
				<label>Date de fin
					<input type="date" name="date_fin" value="<?php echo h($contratEdition->dateFin ?? ''); ?>">
				</label>
				<label>Temps de travail
					<input type="text" name="temps_travail" value="<?php echo h($contratEdition->tempsTravail ?? ''); ?>" placeholder="35h / temps plein">
				</label>
				<label>Salaire brut mensuel
					<input type="number" step="0.01" min="0" name="salaire_brut" value="<?php echo h(isset($contratEdition->salaireBrut) ? (string) $contratEdition->salaireBrut : ''); ?>" required>
				</label>
				<label>Commentaire
					<textarea name="commentaire" rows="4"><?php echo h($contratEdition->commentaire ?? ''); ?></textarea>
				</label>
				<button type="submit">Enregistrer</button>
			</form>
		</div>
	</div>
</section>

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
								<button type="submit">Supprimer</button>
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
