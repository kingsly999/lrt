SELECT ad.id, cl.lorry_status FROM add_invoice ad JOIN close_lorry cl ON ad.id = cl.invoice_id WHERE ad.code = 'MAS' AND ad.status = 'Ontransit' GROUP BY ad.id, cl.lorry_status;  
