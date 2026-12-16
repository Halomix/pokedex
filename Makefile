data:
	python3 pipeline/inventory.py
	python3 -m unittest discover -s pipeline -p "test_*.py"

test:
	python3 -m unittest discover -s pipeline -p "test_*.py"

.PHONY: data test
