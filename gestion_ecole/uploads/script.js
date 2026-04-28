document.queryselectorall("a[href*='supprimer']").foreach(link = {
	link.addeventlistener("click",function(e){
		if (!confirm("voulez-vous vraiment supprimer cet eleve ?")) {
			e.preventdefault();
		}
		
	});
});