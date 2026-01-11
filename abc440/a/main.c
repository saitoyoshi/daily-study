#include <stdio.h>

int main(void) {
	int x,y;
	scanf("%d %d", &x, &y);
	for (int i = 0; i < y; i++) {
		x *= 2;
	}
	printf("%d\n", x);
}
