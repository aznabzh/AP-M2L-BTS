<section class="sectionBloc">
	<h2>Mes informations</h2>
	<table class="tableSimple">
		<tr><th>Nom</th><td><?php echo h($intervenantPersonnel->nom); ?></td></tr>
		<tr><th>Prenom</th><td><?php echo h($intervenantPersonnel->prenom); ?></td></tr>
		<tr><th>E-mail</th><td><?php echo h($intervenantPersonnel->email); ?></td></tr>
		<tr><th>Telephone</th><td><?php echo h($intervenantPersonnel->telephone); ?></td></tr>
		<tr><th>Adresse</th><td><?php echo h($intervenantPersonnel->adresse); ?></td></tr>
		<tr><th>Type</th><td><?php echo h(libelleType($intervenantPersonnel->typeIntervenant)); ?></td></tr>
		<tr><th>Role</th><td><?php echo h(libelleRole($intervenantPersonnel->roleConnexion)); ?></td></tr>
		<tr><th>Login</th><td><?php echo h($intervenantPersonnel->login); ?></td></tr>
		<tr><th>Date d'arrivee</th><td><?php echo h(formatDateFr($intervenantPersonnel->dateArrivee)); ?></td></tr>
	</table>
</section>

<?php if ($intervenantPersonnel->typeIntervenant === 'salarie') { ?>
<section class="sectionBloc">
	<h2>Mes contrats</h2>
	<?php if ($contratsPersonnels === []) { ?>
		<p>Aucun contrat enregistre.</p>
	<?php } else { ?>
	<table class="tableSimple">
		<thead>
			<tr>
				<th>Type</th>
				<th>Date debut</th>
				<th>Date fin</th>
				<th>Temps de travail</th>
				<th>Salaire brut</th>
			</tr>
		</thead>
		<tbody>
		<?php foreach ($contratsPersonnels as $contrat) { ?>
			<tr>
				<td><?php echo h($contrat->typeContrat); ?></td>
				<td><?php echo h(formatDateFr($contrat->dateDebut)); ?></td>
				<td><?php echo h(formatDateFr($contrat->dateFin)); ?></td>
				<td><?php echo h($contrat->tempsTravail); ?></td>
				<td><?php echo h(formatMontant($contrat->salaireBrut)); ?></td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
	<?php } ?>
</section>

<section class="sectionBloc">
	<h2>Mes bulletins de salaire</h2>
	<?php if ($bulletinsPersonnels === []) { ?>
		<p>Aucun bulletin disponible pour le moment.</p>
	<?php } else { ?>
	<table class="tableSimple">
		<thead>
			<tr>
				<th>Periode</th>
				<th>Contrat</th>
				<th>Date de depot</th>
				<th>PDF</th>
			</tr>
		</thead>
		<tbody>
		<?php foreach ($bulletinsPersonnels as $bulletin) { ?>
			<tr>
				<td><?php echo h($bulletin->getPeriode()); ?></td>
				<td>#<?php echo h((string) $bulletin->contratId); ?></td>
				<td><?php echo h(formatDateFr($bulletin->dateUpload)); ?></td>
				<td><a href="telechargerBulletin.php?id=<?php echo h((string) $bulletin->id); ?>" target="_blank">Consulter</a></td>
			</tr>
		<?php } ?>
		</tbody>
	</table>
	<?php } ?>
</section>
<?php } ?>
